<?php
/**
 * GreenCredit AI - Layout Footer & Modals
 * 10Alytics Global Hackathon 2026 - Finance Track
 */
?>
        </div><!-- /.gc-content-body -->

        <!-- Bottom Footer -->
        <footer class="py-3 px-4 bg-white border-top text-muted small mt-auto">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <div>
                    <strong>GreenCredit AI</strong> &mdash; 10Alytics Global Hackathon 2026 (Finance Track).
                    <span class="text-secondary ms-1">| Intelligent Finance. Sustainable Future.</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-light text-secondary border font-monospace">Architecture v1.0.0</span>
                    <a href="docs/datasets.md" target="_blank" class="text-decoration-none text-muted hover-emerald">
                        <i class="bi bi-file-earmark-code me-1"></i> Data Specs
                    </a>
                    <a href="http://127.0.0.1:8000/docs" target="_blank" class="text-decoration-none text-muted hover-emerald">
                        <i class="bi bi-lightning-charge me-1"></i> FastAPI Docs
                    </a>
                </div>
            </div>
        </footer>
    </main><!-- /.gc-main-content -->
</div><!-- /.gc-app-wrapper -->

<!-- Assessment Details View Modal -->
<div class="modal fade" id="modalAssessmentDetail" tabindex="-1" aria-labelledby="modalAssessmentDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--gc-radius-lg);">
            <div class="modal-header border-bottom py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="gc-brand-mark me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalAssessmentDetailLabel">Assessment Audit Record</h5>
                        <div class="small text-muted" id="modalRecordSubhead">Module: Financial Inclusion</div>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="modalRecordBody">
                <div class="text-center py-4 text-muted">
                    <div class="spinner-border text-success" role="status"></div>
                    <div class="mt-2 small">Loading audit trace...</div>
                </div>
            </div>
            <div class="modal-footer border-top py-2 px-4 bg-light">
                <span class="small text-muted me-auto"><i class="bi bi-info-circle me-1"></i> Baseline Demonstration Record</span>
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reset Confirmation Modal -->
<div class="modal fade" id="modalResetConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: var(--gc-radius-lg);">
            <div class="modal-body p-4 text-center">
                <div class="text-warning mb-3" style="font-size: 2.5rem;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h5 class="fw-bold mb-2">Reset Demonstration Data?</h5>
                <p class="small text-muted mb-4">
                    This action will reset the SQLite assessments database to the standard 10Alytics baseline demonstration records. Any custom test entries will be cleared.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-sm btn-danger px-3" id="btnConfirmReset">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- GreenCredit Fintech Application Script -->
<script src="public/js/app.js"></script>

</body>
</html>
