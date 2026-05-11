import math


def _normalize(value, min_v, max_v):
    if max_v <= min_v:
        return 0.0
    return max(0.0, min(1.0, (value - min_v) / (max_v - min_v)))


def recommend(payload):
    products = payload.get("products", [])
    user = payload.get("user", {})
    browsing = payload.get("browsing", [])
    purchases = payload.get("purchases", [])
    prefs = payload.get("preferences", {})

    home_size = float(prefs.get("home_size", 1200) or 1200)
    location = str(prefs.get("location", "")).lower()
    interests = set([str(i).lower() for i in prefs.get("category_interests", [])])

    viewed_ids = set([int(v.get("product_id")) for v in browsing if v.get("product_id") is not None])
    bought_ids = set([int(p.get("product_id")) for p in purchases if p.get("product_id") is not None])
    purchase_qty = {}
    for p in purchases:
        pid = p.get("product_id")
        if pid is None:
            continue
        purchase_qty[int(pid)] = purchase_qty.get(int(pid), 0) + int(p.get("quantity", 1))

    scored = []
    for p in products:
        pid = int(p["id"])
        score = 0.0
        reasons = []

        # Category interest
        cat = str(p.get("category_slug", "")).lower()
        if cat in interests:
            score += 26
            reasons.append("matches your category interest")

        # Browsing behavior
        if pid in viewed_ids:
            score += 20
            reasons.append("you viewed this recently")

        # Purchase affinity (same category or complementary)
        if pid in bought_ids:
            score += 8
            reasons.append("familiar with this product line")
        elif cat in {"smart-locks", "smart-doorbells"} and any(
            str(x.get("category_slug", "")).lower() in {"cctv-cameras", "ai-surveillance-kits"} for x in purchases
        ):
            score += 14
            reasons.append("complements your existing security setup")

        # Home size heuristics
        if home_size >= 2500 and cat in {"ai-surveillance-kits", "cctv-cameras", "motion-sensors"}:
            score += 18
            reasons.append("suitable for larger homes")
        elif home_size < 1200 and cat in {"smart-locks", "smart-doorbells", "smart-alarms"}:
            score += 12
            reasons.append("compact-home friendly")

        # Location heuristic
        if any(k in location for k in ["urban", "city"]) and cat in {"smart-doorbells", "smart-locks"}:
            score += 8
            reasons.append("urban-focused access control")
        if any(k in location for k in ["suburb", "rural"]) and cat in {"cctv-cameras", "motion-sensors"}:
            score += 8
            reasons.append("outdoor perimeter coverage")

        # Rating + popularity weight
        rating = float(p.get("rating_avg", 4.0) or 4.0)
        sold = float(purchase_qty.get(pid, 0))
        score += (rating - 3.0) * 7 + min(6.0, sold)

        score = max(0.0, min(100.0, score))
        scored.append({
            "product_id": pid,
            "score": round(score, 2),
            "reason": ", ".join(reasons[:2]) if reasons else "balanced recommendation based on profile",
        })

    scored.sort(key=lambda x: x["score"], reverse=True)
    recommendations = scored[:8]

    # Bundle generation logic
    bundles = []
    top_ids = [r["product_id"] for r in recommendations]
    by_cat = {}
    for p in products:
        by_cat.setdefault(p.get("category_slug"), []).append(int(p["id"]))

    if home_size >= 2200:
        bundle_ids = (by_cat.get("ai-surveillance-kits", [])[:1] +
                      by_cat.get("cctv-cameras", [])[:2] +
                      by_cat.get("motion-sensors", [])[:2])
        bundle_ids = [x for x in bundle_ids if x in top_ids][:5]
        if bundle_ids:
            bundles.append({
                "name": "AI Perimeter Max Bundle",
                "confidence_score": 92.0,
                "reason": "optimized for larger property coverage",
                "product_ids": bundle_ids,
            })

    compact_ids = (by_cat.get("smart-doorbells", [])[:1] +
                   by_cat.get("smart-locks", [])[:1] +
                   by_cat.get("smart-alarms", [])[:1])
    compact_ids = [x for x in compact_ids if x in top_ids][:4]
    if compact_ids:
        bundles.append({
            "name": "Smart Entry Starter Bundle",
            "confidence_score": 85.0,
            "reason": "best entry-point security upgrade",
            "product_ids": compact_ids,
        })

    return {"recommendations": recommendations, "bundles": bundles}


def risk_analyze(payload):
    home_size = float(payload.get("home_size", 1200))
    floors = int(payload.get("floors", 1))
    entry_points = int(payload.get("entry_points", 2))
    neighborhood = str(payload.get("neighborhood_type", "medium")).lower()
    visibility = str(payload.get("outdoor_visibility", "medium")).lower()

    # Risk factors (higher => worse)
    size_risk = _normalize(home_size, 800, 5000) * 18
    floors_risk = _normalize(floors, 1, 5) * 16
    entry_risk = _normalize(entry_points, 1, 12) * 26

    neighborhood_risk_map = {"low": 8, "medium": 16, "high": 30}
    visibility_risk_map = {"high": 5, "medium": 12, "low": 22}

    risk = size_risk + floors_risk + entry_risk
    risk += neighborhood_risk_map.get(neighborhood, 16)
    risk += visibility_risk_map.get(visibility, 12)
    risk = max(0.0, min(100.0, risk))

    safety_score = round(100.0 - risk, 2)
    if safety_score >= 75:
        level = "Low Risk"
    elif safety_score >= 45:
        level = "Medium Risk"
    else:
        level = "High Risk"

    summary = f"Estimated safety score {safety_score}/100 with {level.lower()} profile."
    product_categories = []
    if entry_points >= 4:
        product_categories.extend(["smart-locks", "smart-doorbells"])
    if floors >= 2 or home_size >= 2000:
        product_categories.extend(["cctv-cameras", "motion-sensors"])
    if level != "Low Risk":
        product_categories.extend(["smart-alarms", "ai-surveillance-kits"])
    product_categories = list(dict.fromkeys(product_categories))

    return {
        "safety_score": safety_score,
        "risk_level": level,
        "summary": summary,
        "recommended_categories": product_categories,
    }


def chatbot(payload):
    question = str(payload.get("question", "")).strip().lower()
    context = payload.get("context", {})

    if any(k in question for k in ["install", "setup", "mount"]):
        answer = (
            "For installation: place cameras 8-10ft high, angle toward entry points, "
            "pair doorbell and lock in app, then run motion-zone calibration."
        )
        intent = "installation_help"
    elif any(k in question for k in ["recommend", "best", "suggest"]):
        home_size = context.get("home_size")
        if home_size and float(home_size) > 2200:
            answer = "For larger homes, start with an AI surveillance kit + 2 outdoor cameras + motion sensors per floor."
        else:
            answer = "For typical homes, start with smart lock + video doorbell + alarm hub, then expand with sensors."
        intent = "recommendation"
    elif any(k in question for k in ["warranty", "return", "refund", "delivery"]):
        answer = "SafeNest FAQ: standard warranty is 24 months on core devices; returns require order reference and issue details."
        intent = "faq_policy"
    else:
        answer = (
            "I can help with product guidance, setup steps, compatibility checks, and choosing a bundle. "
            "Tell me your home size and priority areas."
        )
        intent = "general_guidance"

    return {"answer": answer, "intent": intent, "confidence": 0.84}

