import json
import sys

from safenest_ai import recommend, risk_analyze, chatbot


def main():
    task = sys.argv[1] if len(sys.argv) > 1 else ""
    raw = sys.stdin.read().strip()
    payload = json.loads(raw) if raw else {}

    if task == "recommend":
        out = recommend(payload)
    elif task == "risk":
        out = risk_analyze(payload)
    elif task == "chat":
        out = chatbot(payload)
    else:
        out = {"error": f"unknown task: {task}"}

    print(json.dumps(out))


if __name__ == "__main__":
    main()

