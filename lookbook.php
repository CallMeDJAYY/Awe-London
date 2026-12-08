<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section id="lookbook">
    <div class="section-header">
      <span class="eyebrow">Editorial Gallery</span>
      <h2>Nail Inspiration Lookbook</h2>
      <p>Click any set to inspect the finish, estimated price, and add the matching treatment straight to your booking.</p>
    </div>

    <div class="filter-bar" id="galleryFilters">
      <button class="filter-btn active" data-style="all" type="button">All Looks</button>
      <button class="filter-btn" data-style="minimal" type="button">Clean &amp; Glazed</button>
      <button class="filter-btn" data-style="french" type="button">Modern French</button>
      <button class="filter-btn" data-style="editorial" type="button">Editorial Art</button>
    </div>

    <div class="gallery-grid" id="galleryGrid"></div>
  </section>

  <div class="modal" id="lookModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-card">
      <img id="modalImg" src="" alt="Selected nail art design preview" />
      <div class="modal-body">
        <div>
          <span class="eyebrow" id="modalTag"></span>
          <h3 id="modalTitle" style="font-size: 1.85rem; margin-bottom: 0.5rem;"></h3>
          <p id="modalDesc" class="muted-text" style="margin-bottom: 1rem;"></p>
          <strong id="modalPrice" style="font-size: 1.2rem; color: var(--accent-rose-dark);"></strong>
        </div>
        <div style="display: flex; gap: 0.75rem;">
          <button type="button" class="btn-primary" id="modalAddBtn" style="flex: 1;">Add Look to Estimate</button>
          <button type="button" class="btn-outline" id="closeModalBtn">Close</button>
        </div>
      </div>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
