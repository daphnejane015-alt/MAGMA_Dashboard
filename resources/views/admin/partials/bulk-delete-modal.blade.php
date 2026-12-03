<!-- Shared Bulk Delete Confirmation Modal -->
<div id="bulkDeleteModal" class="system-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="bulkDeleteTitle">
    <div class="system-modal-box is-compact" style="padding: 1.75rem; text-align: center;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(239, 68, 68, 0.12); color: #dc2626; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.15rem;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
        </div>
        <h3 id="bulkDeleteTitle" style="font-size: 1.15rem; font-weight: 700; color: var(--potting-soil); margin-bottom: 0.5rem;">
            Delete Selected Records?
        </h3>
        <p style="font-size: 0.85rem; color: var(--gray-500); margin-bottom: 1.5rem; line-height: 1.5;">
            Are you sure you want to delete <strong id="bulkDeleteModalCount" style="color: var(--java-brown);">0</strong> selected trainee record(s)? This action cannot be undone.
        </p>
        <form id="bulkDeleteForm" action="{{ route('admin.registrations.bulkDestroy') }}" method="POST">
            @csrf
            @method('DELETE')
            <div id="bulkDeleteInputs"></div>
            <div style="display: flex; justify-content: center; gap: 0.75rem;">
                <button type="button" onclick="closeBulkDeleteModal()" class="btn-secondary-custom">Cancel</button>
                <button type="submit" id="confirmBulkDeleteBtn" style="background: #dc2626; color: white; border: none; padding: 0.6rem 1.25rem; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 0.875rem;">
                    Delete Selected
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAllRows');
    const triggerBtn = document.getElementById('bulkDeleteTriggerBtn');
    const triggerCountEl = document.getElementById('bulkSelectedCount');
    const modal = document.getElementById('bulkDeleteModal');
    const modalCountEl = document.getElementById('bulkDeleteModalCount');
    const inputsContainer = document.getElementById('bulkDeleteInputs');
    const bulkForm = document.getElementById('bulkDeleteForm');
    const confirmBtn = document.getElementById('confirmBulkDeleteBtn');

    function getRowCheckboxes() {
        return Array.from(document.querySelectorAll('.row-select-checkbox'));
    }

    function syncBulkSelectionUI() {
        const checkboxes = getRowCheckboxes();
        const selected = checkboxes.filter(cb => cb.checked);

        checkboxes.forEach(cb => {
            const row = cb.closest('tr');
            if (row) {
                row.classList.toggle('is-row-selected', cb.checked);
            }
        });

        if (selectAllCheckbox) {
            if (checkboxes.length === 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.disabled = true;
            } else {
                selectAllCheckbox.disabled = false;
                selectAllCheckbox.checked = selected.length === checkboxes.length;
                selectAllCheckbox.indeterminate = selected.length > 0 && selected.length < checkboxes.length;
            }
        }

        if (triggerBtn && triggerCountEl) {
            triggerCountEl.textContent = selected.length;
            triggerBtn.style.display = selected.length > 0 ? 'inline-flex' : 'none';
        }
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checked = this.checked;
            getRowCheckboxes().forEach(cb => {
                cb.checked = checked;
            });
            syncBulkSelectionUI();
        });
    }

    document.addEventListener('change', function(e) {
        if (e.target && e.target.classList.contains('row-select-checkbox')) {
            syncBulkSelectionUI();
        }
    });

    window.openBulkDeleteModal = function() {
        const selected = getRowCheckboxes().filter(cb => cb.checked);
        if (selected.length === 0 || !modal || !inputsContainer) return;

        inputsContainer.innerHTML = '';
        selected.forEach(cb => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'ids[]';
            hidden.value = cb.value;
            inputsContainer.appendChild(hidden);
        });

        if (modalCountEl) modalCountEl.textContent = selected.length;
        if (confirmBtn) {
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Delete Selected';
        }
        modal.style.display = 'flex';
    };

    window.closeBulkDeleteModal = function() {
        if (modal) modal.style.display = 'none';
    };

    if (bulkForm && confirmBtn) {
        bulkForm.addEventListener('submit', function() {
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Deleting...';
        });
    }

    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeBulkDeleteModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
            closeBulkDeleteModal();
        }
    });

    syncBulkSelectionUI();
});
</script>
