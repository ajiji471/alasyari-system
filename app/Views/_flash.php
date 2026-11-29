<?php $errors = session()->getFlashdata('errors'); ?>
<?php if ($errors): ?>
    <div class="mb-5 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-red-200">
        <ul class="list-inside list-disc space-y-1">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>
<?php if (session()->getFlashdata('sukses')): ?>
    <div class="mb-5 rounded-2xl border border-turquoise-500/40 bg-turquoise-500/10 px-4 py-3 text-sm text-turquoise-100">
        <?= esc(session()->getFlashdata('sukses')) ?>
    </div>
<?php endif ?>