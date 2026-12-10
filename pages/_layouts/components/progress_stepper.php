<?php declare(strict_types=1);

/**
 * Reusable ProgressStepper component matching sitio-fe ProgressStepper.astro.
 *
 * Expected variables:
 * @var list<array{title: string, date?: string, status?: string}> $stepperSteps
 * @var array{title?: string, message?: string, type?: string}|null $stepperNote
 */

$stepperSteps = $stepperSteps ?? [];
$stepperNote = $stepperNote ?? null;

$connectorClass = static function (array $currentStep, ?array $nextStep): string {
    if ($nextStep === null) {
        return "";
    }

    $currentStatus = (string) ($currentStep["status"] ?? "pending");
    $nextStatus = (string) ($nextStep["status"] ?? "pending");

    if ($nextStatus === "error") {
        return "line-error";
    }
    if ($nextStatus === "warning") {
        return "line-warning";
    }
    if (
        $currentStatus === "completed" &&
        ($nextStatus === "completed" || $nextStatus === "active")
    ) {
        return "line-completed";
    }

    return "line-pending";
};

$stepCount = count($stepperSteps);
?>
<div class="progress-stepper-container">
    <div class="stepper-track">
        <?php foreach ($stepperSteps as $index => $step): ?>
            <?php
            $stepStatus = (string) ($step["status"] ?? "pending");
            $nextStep = $stepperSteps[$index + 1] ?? null;
            $lineClass = $connectorClass($step, $nextStep);
            $stepDate = (string) ($step["date"] ?? "");
            ?>
            <div class="stepper-step-wrapper">
                <div class="stepper-step step-<?= e($stepStatus) ?>">
                    <div class="step-circle">
                        <?php if ($stepStatus === "completed"): ?>
                            <svg class="step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        <?php elseif ($stepStatus === "error"): ?>
                            <svg class="step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        <?php elseif ($stepStatus === "warning"): ?>
                            <svg class="step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        <?php else: ?>
                            <span class="step-number"><?= e($index + 1) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="step-label-group">
                        <span class="step-title"><?= e($step["title"]) ?></span>
                        <?php if ($stepDate !== ""): ?>
                            <span class="step-date"><?= e($stepDate) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($index < $stepCount - 1): ?>
                    <div class="stepper-line <?= e($lineClass) ?>"></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (
        $stepperNote !== null &&
        trim((string) ($stepperNote["message"] ?? "")) !== ""
    ): ?>
        <?php $noteType = (string) ($stepperNote["type"] ?? "default"); ?>
        <div class="stepper-note-box note-<?= e($noteType) ?>">
            <span class="note-title"><?= e(
                $stepperNote["title"] ?? "Catatan Admin:",
            ) ?></span>
            <p class="note-message"><?= e($stepperNote["message"]) ?></p>
        </div>
    <?php endif; ?>
</div>
