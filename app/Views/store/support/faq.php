<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container" style="max-width:860px;">
        <div class="text-center mb-5">
            <div class="tbs-section-kicker">Client Guide</div>
            <h1 class="tbs-section-title">Frequently Asked Questions</h1>
        </div>

        <div class="accordion" id="faqAccordion">
            <?php foreach ($faqs as $idx => $faq): ?>
                <div class="accordion-item mb-2 border rounded overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?= $idx === 0 ? '' : 'collapsed' ?> fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $idx ?>">
                            <?= esc($faq['q']) ?>
                        </button>
                    </h2>
                    <div id="faq<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted small">
                            <?= esc($faq['a']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <p class="text-muted small mb-3">Still need assistance or want to file an order complaint?</p>
            <a href="<?= base_url('complaints') ?>" class="btn btn-tbs-primary me-2">Complaints &amp; Support</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-tbs-outline">Contact Concierge</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
