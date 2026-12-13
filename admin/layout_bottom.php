</div><!-- /page-content -->
</div><!-- /admin-main -->
</div><!-- /admin-wrapper -->

<!-- CONFIRM MODAL -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal confirm-dialog">
    <div class="modal-body">
      <i class="fas fa-exclamation-triangle"></i>
      <h3 style="color:var(--white);margin:.5rem 0">Are you sure?</h3>
      <p id="confirmMessage">This action cannot be undone.</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" data-close-modal>Cancel</button>
      <button class="btn btn-danger" id="confirmDeleteBtn"><i class="fas fa-trash"></i> Delete</button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script src="/assets/js/admin.js"></script>
<?= $adminExtraJs ?? '' ?>
</body>
</html>
