/**
 * GreenCredit AI - Client-Side Orchestrator
 * 10Alytics Global Hackathon 2026 - Finance Track
 */

document.addEventListener('DOMContentLoaded', () => {
    console.log('GreenCredit AI Web Platform Initialized');

    // Smooth scroll for anchors
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId && targetId !== '#') {
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    // Check microservice status dynamically if online button is clicked
    const testApiBtn = document.getElementById('btn-test-api');
    const apiOutput = document.getElementById('api-test-output');
    
    if (testApiBtn && apiOutput) {
        testApiBtn.addEventListener('click', async () => {
            testApiBtn.disabled = true;
            testApiBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Pinging FastAPI...';
            apiOutput.classList.remove('d-none');
            apiOutput.innerHTML = '<div class="text-muted">Sending request to FastAPI microservice...</div>';

            try {
                const response = await fetch('http://127.0.0.1:8000/health', {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`HTTP Error: ${response.status}`);
                }

                const data = await response.json();
                apiOutput.innerHTML = `
                    <div class="alert alert-success border-0 mb-0 shadow-sm">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-success me-2">200 OK</span>
                            <strong>FastAPI Microservice Response</strong>
                        </div>
                        <pre class="bg-dark text-light p-3 rounded small mb-0"><code>${JSON.stringify(data, null, 2)}</code></pre>
                    </div>
                `;
            } catch (err) {
                apiOutput.innerHTML = `
                    <div class="alert alert-warning border-0 mb-0 shadow-sm">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-warning text-dark me-2">FastAPI Offline</span>
                            <strong>Microservice Not Running Yet</strong>
                        </div>
                        <p class="small mb-1 text-muted">To start the FastAPI service, run the following command in terminal:</p>
                        <pre class="bg-dark text-light p-2 rounded small mb-0"><code>python api/run.py</code></pre>
                    </div>
                `;
            } finally {
                testApiBtn.disabled = false;
                testApiBtn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i> Retest FastAPI Microservice';
            }
        });
    }
});
