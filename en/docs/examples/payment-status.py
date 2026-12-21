"""Python 3.9+. One lookup only. Never deliver goods here."""
import http.client
import json
import os
import re
import sys

token = os.getenv("CUBEPAY_API_TOKEN")
authority = os.getenv("CUBEPAY_AUTHORITY", "")
if not token or not re.fullmatch(r"[a-f0-9]{50}", authority):
    sys.exit("Set CUBEPAY_API_TOKEN and CUBEPAY_AUTHORITY.")

conn = http.client.HTTPSConnection("cubevps.ir", timeout=10)
try:
    conn.request("POST", "/smspay/api/payment-status.php",
                 body=json.dumps({"authority": authority}),
                 headers={"Authorization": f"Bearer {token}", "Content-Type": "application/json"})
    response = conn.getresponse()
    if response.status == 429:
        sys.exit(f"Retry after {response.getheader('Retry-After', '60')} seconds.")
    if response.status != 200:
        sys.exit(f"Status unknown (HTTP {response.status}).")
    data = json.loads(response.read())
except (OSError, ValueError, http.client.HTTPException):
    sys.exit("Status unknown.")
finally:
    conn.close()

states = ("pending", "paid", "verified", "expired", "failed")
if (not isinstance(data, dict) or data.get("success") is not True
        or data.get("status") not in states or not isinstance(data.get("is_test"), bool)):
    sys.exit("Unexpected response.")
print("test" if data["is_test"] else "live", data["status"])
