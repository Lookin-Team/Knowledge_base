#!/usr/bin/env python3
"""Systemd ExecCondition: snapshot is due 14 Moscow calendar days after last success."""
import datetime as dt
import json
from pathlib import Path
import re
import sys
from zoneinfo import ZoneInfo

STATE = Path('/opt/lookin-base/backups/drive-status.json')


def due(record, now):
    if record.get('result') != 'PASS' or record.get('download_verified') is not True:
        raise ValueError('No verified backup receipt')
    name = record['snapshot']
    if not re.fullmatch(r'\d{8}T\d{6}Z\.tar\.gz\.age', name):
        raise ValueError('Invalid snapshot receipt')
    snapshot = dt.datetime.strptime(name[:16], '%Y%m%dT%H%M%SZ').replace(tzinfo=dt.timezone.utc)
    zone = ZoneInfo('Europe/Moscow')
    last = snapshot.astimezone(zone).date()
    today = now.astimezone(zone).date()
    if today < last:
        raise ValueError('Snapshot date is in the future')
    return today >= last + dt.timedelta(days=14)


if __name__ == '__main__':
    try:
        # Use the snapshot date, not checked_utc: rechecking an old archive must
        # never postpone a new snapshot. Invalid/missing state fails visibly.
        sys.exit(0 if due(json.loads(STATE.read_text()), dt.datetime.now(dt.timezone.utc)) else 1)
    except Exception:
        print('Cannot determine backup due date; inspect protected receipt.', file=sys.stderr)
        sys.exit(255)
