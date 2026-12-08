const form = document.getElementById("styleForm");
const results = document.getElementById("results");

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const button = form.querySelector("button");
  button.disabled = true;
  button.textContent = "Finding your outfits...";

  try {
    const params = new URLSearchParams(new FormData(form));
    const response = await fetch(`suggestions.php?${params.toString()}`);
    const data = await response.json();

    if (!response.ok || data.error) throw new Error(data.error || "Something went wrong.");
    renderOutfits(data);
  } catch (error) {
    results.innerHTML = `<p class="message error">${escapeHTML(error.message)}</p>`;
  } finally {
    button.disabled = false;
    button.innerHTML = 'Get outfit suggestions <span>→</span>';
  }
});

function renderOutfits(outfits) {
  if (!outfits.length) {
    results.innerHTML = `<div class="empty-state"><div class="hanger">♡</div><h3>No exact match found</h3><p>Try selecting “Any Style” or another season.</p></div>`;
    return;
  }

  results.innerHTML = `<div class="result-heading"><div><p class="eyebrow">YOUR STYLE PICKS</p><h3>${outfits.length} outfit idea${outfits.length === 1 ? "" : "s"} for you</h3></div></div>
    <div class="outfit-grid">${outfits.map(item => `
      <article class="outfit-card">
        <div class="outfit-image" style="background-image:url('${safeImage(item.image_url)}')">
          <span>${escapeHTML(item.style)}</span>
        </div>
        <div class="outfit-info">
          <p class="card-meta">${escapeHTML(item.occasion)} · ${escapeHTML(item.season)}</p>
          <h4>${escapeHTML(item.title)}</h4>
          <p>${escapeHTML(item.description)}</p>
          <div class="color-line"><i style="background:${safeColor(item.color)}"></i> ${escapeHTML(item.color)} tones</div>
        </div>
      </article>`).join("")}</div>`;
}

function escapeHTML(value) {
  return String(value ?? "").replace(/[&<>"']/g, char => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
  })[char]);
}
function safeImage(value) {
  const url = String(value || "");
  return /^https:\/\/images\.unsplash\.com\//.test(url) ? url : "https://images.unsplash.com/photo-1483985988355-763728e1935b?w=900";
}
function safeColor(value) {
  return /^[a-zA-Z]+$/.test(String(value)) ? value : "tan";
}
