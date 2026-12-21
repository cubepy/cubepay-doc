// Node.js 18+. One lookup only. Never deliver goods here.
const { CUBEPAY_API_TOKEN: token, CUBEPAY_AUTHORITY: authority } = process.env;
if (!token || !/^[a-f0-9]{50}$/.test(authority ?? "")) {
  console.error("Set CUBEPAY_API_TOKEN and CUBEPAY_AUTHORITY.");
  process.exit(1);
}
try {
  const response = await fetch("https://cubevps.ir/smspay/api/payment-status.php", {
    method: "POST",
    headers: { Authorization: `Bearer ${token}`, "Content-Type": "application/json" },
    body: JSON.stringify({ authority }),
    redirect: "error",
    signal: AbortSignal.timeout(10000)
  });
  if (response.status === 429) {
    console.error(`Retry after ${response.headers.get("Retry-After") ?? 60} seconds.`);
    process.exitCode = 1;
  } else if (response.status !== 200) {
    console.error(`Status unknown (HTTP ${response.status}).`);
    process.exitCode = 1;
  } else {
    const data = await response.json();
    const states = ["pending", "paid", "verified", "expired", "failed"];
    if (data.success !== true || !states.includes(data.status) || typeof data.is_test !== "boolean") {
      throw new Error();
    }
    console.log(data.is_test ? "test" : "live", data.status);
  }
} catch {
  console.error("Status unknown.");
  process.exitCode = 1;
}
