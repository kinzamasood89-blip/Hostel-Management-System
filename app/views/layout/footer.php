  </main>
  <footer class="app-footer">
    Hostel Management System | Group 4 | University of Chakwal
  </footer>
</div>

<div id="confirmDeleteModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
  <div class="modal-box">
    <h3 id="confirmModalTitle">Confirm Action</h3>
    <p id="confirmModalMessage">Are you sure? This cannot be undone.</p>
    <div class="modal-actions">
      <button type="button" id="confirmModalCancel" class="btn btn-outline">Cancel</button>
      <button type="button" id="confirmModalSubmit" class="btn btn-danger">Delete</button>
    </div>
  </div>
</div>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
