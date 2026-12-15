import csv
import sys
from collections import defaultdict


def percentile(values, share):
    ordered = sorted(values)
    return ordered[min(len(ordered) - 1, int(len(ordered) * share))]


def summarize(path):
    groups = defaultdict(list)
    failures = {}
    first, last = None, None
    for row in csv.DictReader(open(path, encoding="utf-8")):
        if not row["label"].startswith("S"):
            continue
        stamp = int(row["timeStamp"])
        first = stamp if first is None else min(first, stamp)
        last = stamp if last is None else max(last, stamp)
        groups[row["label"]].append((int(row["elapsed"]), row["success"] == "true"))
        if row["success"] != "true" and row["label"] not in failures:
            failures[row["label"]] = (row["responseCode"], row["failureMessage"][:120].replace("\n", " "))
    seconds = max(1, (last - first) / 1000) if first else 1
    return groups, failures, seconds


def render(groups, failures, seconds):
    lines = [f"{'transaksi':44} {'n':>6} {'err%':>6} {'avg':>6} {'p50':>6} {'p95':>6} {'p99':>6}"]
    total, bad = 0, 0
    for label in sorted(groups):
        times = [t for t, _ in groups[label]]
        errors = sum(1 for _, ok in groups[label] if not ok)
        total += len(times)
        bad += errors
        lines.append(
            f"{label[:44]:44} {len(times):6} {100 * errors / len(times):6.2f} {sum(times) // len(times):6} "
            f"{percentile(times, 0.5):6} {percentile(times, 0.95):6} {percentile(times, 0.99):6}"
        )
    lines.append(f"transaksi/detik: {total / seconds:.2f}   total: {total}   error: {bad} ({100 * bad / max(total, 1):.2f}%)")
    for label, (code, message) in failures.items():
        lines.append(f"GAGAL {label[:40]} kode={code} {message}")
    return "\n".join(lines)


if __name__ == "__main__":
    print(render(*summarize(sys.argv[1])))
