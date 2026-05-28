<style>
    .budget-banner {
        background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
        color: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .budget-title {
        font-weight: 800;
        letter-spacing: 1px;
    }

    .live-badge {
        background: linear-gradient(90deg, #ff0000 0%, #ff6b6b 100%);
        color: white;
        font-weight: 700;
        padding: 4px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        margin-left: 10px;
        vertical-align: middle;
    }

    .viksit-title {
        color: #4fc3f7;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        font-weight: 700;
    }

    .budget-description {
        font-weight: 300;
        line-height: 1.6;
        opacity: 0.9;
        font-size: 1.05rem;
    }

    .highlight-badge {
        background: linear-gradient(90deg, #ff6b00 0%, #ff8f00 100%);
        color: white;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 25px;
        border: none;
        transition: all 0.3s ease;
    }

    .highlight-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
    }

    .allocation-btn {
        background: transparent;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 25px;
        transition: all 0.3s ease;
    }

    .allocation-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
        transform: translateY(-2px);
    }

    .countdown-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 15px;
        backdrop-filter: blur(10px);
    }

    .countdown-number {
        font-size: 2rem;
        font-weight: 800;
        color: #4fc3f7;
        line-height: 1;
    }

    .countdown-label {
        font-size: 0.8rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @media (max-width: 768px) {
        .budget-title {
            font-size: 2rem;
        }

        .viksit-title {
            font-size: 2.5rem;
        }

        .countdown-number {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container py-4">
    <div class="budget-banner p-4 p-md-5 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="mb-4">
                    <h1 class="budget-title display-4 mb-2">
                        UNION BUDGET 2026
                        <span class="live-badge">LIVE</span>
                    </h1>
                    <h2 class="viksit-title display-4 fw-bold mb-3">
                        Planning Today For A<br>
                        <span class="display-3">Viksit Bharat Tomorrow</span>
                    </h2>
                </div>

                <p class="budget-description mb-4">
                    Unveiling the most significant tax reforms and fiscal policies of the
                    decade. Explore interactive dashboards, sector-wise growth projections,
                    and personalized tax impact analysis.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('budget.budget') }}" class="btn highlight-badge d-inline-flex align-items-center">
                        Explore Budget Amendment
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="countdown-box text-center">
                    <h5 class="mb-3 fw-bold">
                        <i class="bi bi-clock-history me-2"></i>Countdown to Budget
                    </h5>

                    <div id="budget-countdown" class="mb-3">
                        <div class="row g-2 text-center">
                            <div class="col-6">
                                <div class="mb-3">
                                    <div id="countdown-days" class="countdown-number">00</div>
                                    <div class="countdown-label">Days</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <div id="countdown-hours" class="countdown-number">00</div>
                                    <div class="countdown-label">Hours</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div>
                                    <div id="countdown-minutes" class="countdown-number">00</div>
                                    <div class="countdown-label">Minutes</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div>
                                    <div id="countdown-seconds" class="countdown-number">00</div>
                                    <div class="countdown-label">Seconds</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <small class="opacity-80">
                            <i class="bi bi-calendar-event me-1"></i>
                            February 1, 2026
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>


<script>
    function updateCountdown() {
        const budgetDate = new Date('February 1, 2026 11:00:00').getTime();
        const now = new Date().getTime();
        const distance = budgetDate - now;

        if (distance < 0) {
            document.getElementById('budget-countdown').innerHTML =
                '<div class="alert alert-success text-center"><h5 class="mb-0">Budget 2026 has been announced!</h5></div>';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById('countdown-days').innerText = days.toString().padStart(2, '0');
        document.getElementById('countdown-hours').innerText = hours.toString().padStart(2, '0');
        document.getElementById('countdown-minutes').innerText = minutes.toString().padStart(2, '0');
        document.getElementById('countdown-seconds').innerText = seconds.toString().padStart(2, '0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
</script>
