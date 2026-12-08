const services = [
  { id: 1, name: "Awe Signature Gel Manicure", category: "manicure", price: 42, duration: 45, desc: "Precision Russian-inspired e-file cuticle work, nail shaping, HEMA-free Japanese gel colour, and organic neroli oil." },
  { id: 2, name: "BIAB Builder Gel Overlay", category: "manicure", price: 52, duration: 60, desc: "Strengthening builder-in-a-bottle overlay designed to grow natural nails without chipping for up to 4 weeks." },
  { id: 3, name: "BIAB Infill & Fresh Colour", category: "manicure", price: 48, duration: 60, desc: "Refinement of existing Awe London builder gel with fresh apex rebalance and high-shine top coat." },
  { id: 4, name: "Aprés Gel-X Soft Gel Extensions", category: "extensions", price: 68, duration: 75, desc: "Lightweight, soak-off full-cover soft gel extensions in almond, coffin, or square lengths plus gel polish." },
  { id: 5, name: "Sculpted Hard Gel Extensions", category: "extensions", price: 78, duration: 90, desc: "Custom form-sculpted extensions engineered for extra length, durability, and slim editorial architecture." },
  { id: 6, name: "Soho Spa Gel Pedicure", category: "pedicure", price: 58, duration: 60, desc: "Warm eucalyptus mineral soak, callus smoothing, exfoliating sugar scrub, hot towel wrap, and gel finish." },
  { id: 7, name: "Express Dry Gel Pedicure", category: "pedicure", price: 44, duration: 40, desc: "Cuticle tidy, nail shaping, buffing, and long-wear gel polish application." },
  { id: 8, name: "Glazed Pearl Chrome Finish", category: "nailart", price: 14, duration: 15, desc: "Mirror-sheen pearl or metallic chrome powder burnished over any gel or BIAB base." },
  { id: 9, name: "Micro-French or Aura Airbrush", category: "nailart", price: 18, duration: 20, desc: "Ultra-fine hand-painted French tips or soft diffused Korean aura gradients across all ten nails." },
  { id: 10, name: "Bespoke Tier 3 Editorial Art", category: "nailart", price: 32, duration: 35, desc: "3D sculpted gel droplets, tortoiseshell, croc print, or intricate hand-painted miniature motifs." }
];

const looks = [
  {
    id: 101,
    title: "Chelsea Glazed Milk",
    style: "minimal",
    tag: "Clean & Glazed",
    price: 66,
    serviceIds: [2, 8],
    img: "https://images.unsplash.com/photo-1632345031435-8727f6897d53?auto=format&fit=crop&w=800&q=80",
    desc: "Sheer milky pink BIAB overlay finished with iridescent pearl chrome dust on short squoval nails."
  },
  {
    id: 102,
    title: "Soho Micro-French",
    style: "french",
    tag: "Modern French",
    price: 70,
    serviceIds: [2, 9],
    img: "https://images.unsplash.com/photo-1607779097040-26e80aa78e66?auto=format&fit=crop&w=800&q=80",
    desc: "Ultra-delicate espresso-lined micro-French tips over a translucent nude builder base."
  },
  {
    id: 103,
    title: "Rose Quartz Aura",
    style: "editorial",
    tag: "Editorial Art",
    price: 86,
    serviceIds: [4, 9],
    img: "https://images.unsplash.com/photo-1610992015732-2449b76344bc?auto=format&fit=crop&w=800&q=80",
    desc: "Medium almond Gel-X extensions featuring a diffused rose-blush airbrush aura centre."
  },
  {
    id: 104,
    title: "Mayfair Espresso Velvet",
    style: "minimal",
    tag: "Clean & Glazed",
    price: 56,
    serviceIds: [1, 8],
    img: "https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&w=800&q=80",
    desc: "Deep roasted cocoa magnetic cat-eye gel with a velvety light-shifting sheen."
  },
  {
    id: 105,
    title: "3D Molten Chrome",
    style: "editorial",
    tag: "Editorial Art",
    price: 100,
    serviceIds: [4, 10],
    img: "https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=800&q=80",
    desc: "Sculpted silver 3D relief lines layered over a sheer blush Gel-X extension set."
  },
  {
    id: 106,
    title: "Double Chrome French",
    style: "french",
    tag: "Modern French",
    price: 70,
    serviceIds: [2, 9],
    img: "https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=800&q=80",
    desc: "Champagne gold double-outline French tips crafted on natural almond BIAB nails."
  }
];

let selectedIds = JSON.parse(localStorage.getItem("awe_selected_ids") || "[]");
let activeLook = null;

function saveSelection() {
  localStorage.setItem("awe_selected_ids", JSON.stringify(selectedIds));
}

function createFallbackSvg(label) {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="600" height="750" viewBox="0 0 600 750">
    <rect width="600" height="750" fill="#f2e8e4"/>
    <circle cx="300" cy="310" r="110" fill="#faf7f5" opacity="0.8"/>
    <text x="50%" y="315" text-anchor="middle" font-family="Georgia, serif" font-size="24" fill="#1e1918">AWE LONDON</text>
    <text x="50%" y="350" text-anchor="middle" font-family="sans-serif" font-size="15" fill="#6c605c">${label}</text>
  </svg>`;
  return "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(svg);
}

function attachImageFallback(imgEl, label) {
  if (!imgEl) return;
  imgEl.onerror = () => {
    imgEl.onerror = null;
    imgEl.src = createFallbackSvg(label);
  };
}

function renderMenu(filter = "all") {
  const grid = document.getElementById("menuGrid");
  if (!grid) return;

  const filtered = filter === "all" ? services : services.filter(s => s.category === filter);
  grid.innerHTML = filtered.map(service => {
    const isAdded = selectedIds.includes(service.id);
    return `
      <article class="service-card">
        <div>
          <div class="service-top">
            <h3 class="service-title">${service.name}</h3>
            <span class="service-price">&pound;${service.price}</span>
          </div>
          <div class="service-meta">${service.duration} mins &bull; ${service.category}</div>
          <p class="service-desc">${service.desc}</p>
        </div>
        <div class="service-actions">
          <span class="tooltip-badge" data-tooltip="Formulated without HEMA monomer to minimize skin sensitivity.">HEMA-Free Formula</span>
          <button type="button" class="btn-add ${isAdded ? "added" : ""}" onclick="toggleService(${service.id})">
            ${isAdded ? "&#10003; Added" : "+ Add to Estimate"}
          </button>
        </div>
      </article>
    `;
  }).join("");
}

function renderGallery(styleFilter = "all") {
  const grid = document.getElementById("galleryGrid");
  if (!grid) return;

  const filtered = styleFilter === "all" ? looks : looks.filter(l => l.style === styleFilter);
  grid.innerHTML = filtered.map(look => `
    <article class="look-card" onclick="openLookModal(${look.id})">
      <div class="look-img-wrap">
        <span class="look-tag">${look.tag}</span>
        <img src="${look.img}" alt="${look.title} nail design" loading="lazy" />
      </div>
      <div class="look-info">
        <h3>${look.title}</h3>
        <span>From &pound;${look.price}</span>
      </div>
    </article>
  `).join("");

  grid.querySelectorAll("img").forEach((img, idx) => {
    attachImageFallback(img, filtered[idx].title);
  });
}

function toggleService(id) {
  if (selectedIds.includes(id)) {
    selectedIds = selectedIds.filter(item => item !== id);
  } else {
    selectedIds.push(id);
  }
  saveSelection();
  updateEstimateUI();

  const activeBtn = document.querySelector("#menuFilters .filter-btn.active");
  if (activeBtn) {
    renderMenu(activeBtn.dataset.filter);
  }
}

function updateEstimateUI() {
  const selectedServices = services.filter(s => selectedIds.includes(s.id));
  const artistSelect = document.getElementById("artistSelect");
  const artistUpcharge = artistSelect && artistSelect.value.includes("Master") ? 10 : 0;

  const baseTotal = selectedServices.reduce((sum, s) => sum + s.price, 0);
  const total = selectedServices.length ? baseTotal + artistUpcharge : 42 + artistUpcharge;
  const duration = selectedServices.reduce((sum, s) => sum + s.duration, 0);

  const countBadge = document.getElementById("estimateCount");
  if (countBadge) countBadge.textContent = selectedServices.length;

  const drawerTotal = document.getElementById("drawerTotal");
  const drawerDuration = document.getElementById("drawerDuration");
  const drawerItems = document.getElementById("drawerItems");

  if (drawerTotal) drawerTotal.innerHTML = `&pound;${selectedServices.length ? baseTotal : 0}`;
  if (drawerDuration) drawerDuration.textContent = `${duration} mins`;

  if (drawerItems) {
    if (selectedServices.length === 0) {
      drawerItems.innerHTML = `<p class="muted-text">Your estimate is currently empty. Add treatments to calculate total cost and time.</p>`;
    } else {
      drawerItems.innerHTML = selectedServices.map(s => `
        <div class="drawer-item">
          <div>
            <div style="font-weight: 500; font-size: 0.92rem;">${s.name}</div>
            <div class="muted-text" style="font-size: 0.8rem;">${s.duration} mins &bull; &pound;${s.price}</div>
          </div>
          <button type="button" class="remove-btn" onclick="toggleService(${s.id})">Remove</button>
        </div>
      `).join("");
    }
  }

  const formSummary = document.getElementById("formServiceSummary");
  const formDuration = document.getElementById("formDurationSummary");
  const formTotal = document.getElementById("formTotalPrice");
  const hiddenTreatments = document.getElementById("hiddenTreatments");
  const hiddenTotal = document.getElementById("hiddenTotalPrice");

  if (formSummary && formTotal) {
    const label = selectedServices.length
      ? selectedServices.map(s => s.name).join(" + ")
      : "Awe Signature Gel Manicure (Default)";
    formSummary.textContent = label;
    if (formDuration) {
      formDuration.textContent = selectedServices.length
        ? `Estimated session: ${duration} mins`
        : "Standard 45 min appointment";
    }
    formTotal.innerHTML = `&pound;${total}`;
    if (hiddenTreatments) hiddenTreatments.value = label;
    if (hiddenTotal) hiddenTotal.value = total;
  }
}

function openLookModal(lookId) {
  activeLook = looks.find(l => l.id === lookId);
  const modal = document.getElementById("lookModal");
  if (!activeLook || !modal) return;

  const modalImg = document.getElementById("modalImg");
  modalImg.src = activeLook.img;
  modalImg.alt = activeLook.title;
  attachImageFallback(modalImg, activeLook.title);

  document.getElementById("modalTag").textContent = activeLook.tag;
  document.getElementById("modalTitle").textContent = activeLook.title;
  document.getElementById("modalDesc").textContent = activeLook.desc;
  document.getElementById("modalPrice").innerHTML = `Complete Look Estimate: &pound;${activeLook.price}`;
  modal.classList.add("open");
}

document.addEventListener("DOMContentLoaded", () => {
  const menuFilters = document.getElementById("menuFilters");
  if (menuFilters) {
    menuFilters.addEventListener("click", e => {
      if (!e.target.classList.contains("filter-btn")) return;
      menuFilters.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
      e.target.classList.add("active");
      renderMenu(e.target.dataset.filter);
    });
  }

  const galleryFilters = document.getElementById("galleryFilters");
  if (galleryFilters) {
    galleryFilters.addEventListener("click", e => {
      if (!e.target.classList.contains("filter-btn")) return;
      galleryFilters.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
      e.target.classList.add("active");
      renderGallery(e.target.dataset.style);
    });
  }

  const drawer = document.getElementById("estimateDrawer");
  const backdrop = document.getElementById("drawerBackdrop");
  const openDrawerBtn = document.getElementById("openDrawerBtn");
  const closeDrawerBtn = document.getElementById("closeDrawerBtn");

  function toggleDrawer(open) {
    if (drawer) drawer.classList.toggle("open", open);
    if (backdrop) backdrop.classList.toggle("open", open);
  }

  if (openDrawerBtn) openDrawerBtn.addEventListener("click", () => toggleDrawer(true));
  if (closeDrawerBtn) closeDrawerBtn.addEventListener("click", () => toggleDrawer(false));
  if (backdrop) backdrop.addEventListener("click", () => toggleDrawer(false));

  const lookModal = document.getElementById("lookModal");
  const closeModalBtn = document.getElementById("closeModalBtn");
  const modalAddBtn = document.getElementById("modalAddBtn");

  if (closeModalBtn && lookModal) {
    closeModalBtn.addEventListener("click", () => lookModal.classList.remove("open"));
    lookModal.addEventListener("click", e => {
      if (e.target.id === "lookModal") lookModal.classList.remove("open");
    });
  }

  if (modalAddBtn) {
    modalAddBtn.addEventListener("click", () => {
      if (!activeLook) return;
      activeLook.serviceIds.forEach(id => {
        if (!selectedIds.includes(id)) selectedIds.push(id);
      });
      saveSelection();
      updateEstimateUI();
      if (lookModal) lookModal.classList.remove("open");
      toggleDrawer(true);
    });
  }

  const artistSelect = document.getElementById("artistSelect");
  if (artistSelect) artistSelect.addEventListener("change", updateEstimateUI);

  const dateInput = document.getElementById("dateInput");
  if (dateInput) {
    const today = new Date().toISOString().split("T")[0];
    dateInput.min = today;
    if (!dateInput.value) dateInput.value = today;
  }

  const heroImg = document.querySelector(".hero-visual img");
  if (heroImg) attachImageFallback(heroImg, heroImg.dataset.fallback || "Awe London");

  renderMenu();
  renderGallery();
  updateEstimateUI();
});
