# SafeNest AI Logic

This document explains the AI-powered logic implemented in SafeNest.

## 1) Product Recommendation Algorithm

The recommendation engine combines:

- Home profile (`home_size`, `location`, `category_interests`)
- Browsing history (`user_browsing_histories`)
- Purchase history (`order_items` joined with user orders)
- Product signals (category, featured state, rating patterns)

### Scoring overview

Each candidate product receives a weighted score:

- Category-interest match: high positive weight
- Recently browsed: positive weight
- Complementary to prior purchases: positive weight
- Home-size fit (small/large home heuristics): positive weight
- Location fit (urban vs suburban/rural): positive weight
- Product quality signal (avg review rating): moderate weight

Top-scoring products are stored in `recommendations` with reasons.

### Bundle generation

Bundles are generated from top-ranked category combinations:

- Large-home pattern: AI kit + cameras + sensors
- Entry-security pattern: smart lock + doorbell + alarm

Bundles are stored in `ai_product_bundles`.

## 2) Home Security Risk Scoring Algorithm

Inputs:

- Home size
- Floors
- Entry points
- Neighborhood type
- Outdoor visibility

### Risk model

The model computes weighted risk factors:

- Larger homes -> increased perimeter complexity
- More floors -> increased blind spots
- More entry points -> increased exposure
- Neighborhood risk -> context multiplier
- Lower visibility -> increased vulnerability

`safety_score = 100 - risk` and clamped to `0..100`.

Risk levels:

- `75..100`: Low Risk
- `45..74.99`: Medium Risk
- `<45`: High Risk

Results are persisted in `risk_analysis` metadata, including recommended categories.

## 3) Fraud Detection Logic

Fraud signals are written to `fraud_logs`.

### Failed login detection

On auth failure:

- Laravel rate-limiter attempt count is read
- A fraud event is recorded with severity by threshold

### Checkout risk detection

On successful checkout:

- Abnormal order velocity (multiple orders in short window)
- Suspicious payment amount threshold
- Multiple IP activity in recent period

Each triggered signal creates a fraud log event visible in admin.

## 4) AI Chatbot Logic

Chatbot supports:

- Product guidance
- FAQs
- Installation help
- Smart recommendation prompts

Conversation messages are stored in `ai_chat_messages`.

### Response flow

1. User prompt saved (`role=user`)
2. Python intent heuristics are called
3. Assistant response saved (`role=assistant`)
4. AJAX returns answer + confidence metadata

## Python Integration

Python entrypoint:

- `python_ai/runner.py`

Core logic:

- `python_ai/safenest_ai.py`

Laravel bridge:

- `App\Services\Ai\PythonAiBridge`

Execution strategy:

- Tries `python`, then `py`, then `python3`
- Sends JSON payload through STDIN
- Parses JSON response from STDOUT
- Falls back to Laravel-native heuristics if Python is unavailable

