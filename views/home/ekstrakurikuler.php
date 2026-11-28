        <div class="text-center py-4 mb-3">
            <h1 class="display-5 fw-bold text-dark mb-2">Ekstrakurikuler</h1>
            <p class="lead text-muted col-lg-8 mx-auto">
                Wadah mengembangkan bakat dan minat peserta didik di luar jam pelajaran
            </p>
        </div>

        <?php if (empty($ekskul)): ?>
            <div class="card shadow-sm border-0 text-center py-5">
                <div class="card-body">
                    <i class="fas fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-0">Data ekstrakurikuler belum tersedia.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($ekskul as $x): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card h-100 shadow-sm border-0 overflow-hidden">
                            <img src="<?= imageUrl($x['image']) ?>" alt="<?= htmlspecialchars($x['name']) ?>"
                                class="card-img-top object-fit-cover" style="height: 200px;"
                                onerror="this.onerror=null;this.src='<?= url('assets/img/no-image.jpg') ?>'">

                            <div class="card-body d-flex flex-column">
                                <h2 class="card-title h5 fw-bold mb-2"><?= htmlspecialchars($x['name']) ?></h2>

                                <p class="card-text text-secondary small flex-grow-1 mb-3">
                                    <?= htmlspecialchars($x['description'] ?? '') ?>
                                </p>

                                <?php if (!empty($x['coach'])): ?>
                                    <div class="small text-muted"><i class="fa-solid fa-chalkboard-user me-2"></i>Pembina: <?= htmlspecialchars($x['coach']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($x['schedule'])): ?>
                                    <div class="small text-muted"><i class="fa-regular fa-clock me-2"></i><?= htmlspecialchars($x['schedule']) ?></div>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>