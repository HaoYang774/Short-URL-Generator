const btn = document.getElementById("btn");
const input = document.getElementById("url");
const result = document.getElementById("result");

btn.addEventListener("click", async () => {
  const url = input.value.trim();

  result.style.display = "none";
  result.textContent = "";

  if (!url) {
    result.style.display = "block";
    result.textContent = "Error: URL is required";
    return;
  }

  try {
    const res = await fetch("../api/shorten.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ url })
    });

    const data = await res.json();

    if (!res.ok) {
      result.style.display = "block";
      result.textContent = "Error: " + (data.error || "Unknown error");
      return;
    }

    // Success output (clickable link)
    result.style.display = "block";
    result.innerHTML = `
      <strong>Short URL:</strong>
      <a href="${data.short_url}" target="_blank" rel="noopener noreferrer">
        ${data.short_url}
      </a>
      <br><br>
      <button id="copyBtn">Copy</button>
    `;

    // Copy-to-clipboard
    document.getElementById("copyBtn").addEventListener("click", async () => {
      try {
        await navigator.clipboard.writeText(data.short_url);
        document.getElementById("copyBtn").textContent = "Copied!";
      } catch (err) {
        document.getElementById("copyBtn").textContent = "Copy failed";
      }
    });

  } catch (err) {
    result.style.display = "block";
    result.textContent = "Error: Failed to call API";
  }
});
