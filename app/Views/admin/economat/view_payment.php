<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<?php
$paymentMethodLabels = ['CASH' => 'Espèces', 'CHECK' => 'Chèque', 'BANK_TRANSFER' => 'Virement bancaire', 'MOBILE_MONEY' => 'Mobile Money'];
$reference = $payment['reference_number'] ?: 'PAY-' . str_pad((string) $payment['id'], 6, '0', STR_PAD_LEFT);
$studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')) ?: 'N/A';
?>

<div class="container">
    <div class="columns is-vcentered">
        <div class="column">
            <h1 class="title">
                <span class="icon"><i class="fas fa-eye"></i></span>
                Détails du Paiement
            </h1>
            <p class="subtitle">Informations complètes sur le paiement #<?= $payment['id'] ?></p>
        </div>
        <div class="column is-narrow">
            <div class="buttons">
                <a href="/admin/economat/payments/<?= $payment['id'] ?>/edit" class="button is-warning">
                    <span class="icon"><i class="fas fa-edit"></i></span>
                    <span>Modifier</span>
                </a>
                <a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year) ?>" class="button is-info is-light">
                    <span class="icon"><i class="fas fa-arrow-left"></i></span>
                    <span>Retour à la liste</span>
                </a>
                <a href="/admin/economat/payments/<?= $payment['id'] ?>/print" class="button is-success" target="_blank">
                    <span class="icon"><i class="fas fa-print"></i></span>
                    <span>Imprimer Reçu</span>
                </a>
                <a href="/admin/economat/payments/<?= $payment['id'] ?>/pdf" class="button is-danger is-light">
                    <span class="icon"><i class="fas fa-file-pdf"></i></span>
                    <span>Exporter PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Informations principales -->
    <div class="columns">
        <div class="column">
            <div class="box">
                <h3 class="title is-4">
                    <span class="icon"><i class="fas fa-info-circle"></i></span>
                    Informations du Paiement
                </h3>
                
                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Référence</label>
                            <p class="title is-5"><?= esc($reference) ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Statut</label>
                            <span class="tag is-success is-large">Payé</span>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Date de paiement</label>
                            <p class="title is-5"><?= !empty($payment['payment_date']) ? date('d/m/Y', strtotime($payment['payment_date'])) : 'N/A' ?></p>
                        </div>
                    </div>
                </div>

                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Montant payé</label>
                            <p class="title is-4 has-text-success"><?= number_format((float) ($payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Méthode de paiement</label>
                            <span class="tag is-info is-medium"><?= esc($paymentMethodLabels[$payment['payment_method']] ?? ($payment['payment_method'] ?? 'N/A')) ?></span>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Type de frais</label>
                            <p class="title is-5"><?= esc($feeType['name'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations de l'élève -->
    <div class="columns">
        <div class="column">
            <div class="box">
                <h3 class="title is-4">
                    <span class="icon"><i class="fas fa-user-graduate"></i></span>
                    Informations de l'Élève
                </h3>
                
                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Nom complet</label>
                            <p class="title is-5"><?= esc($studentName) ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Matricule</label>
                            <p class="title is-5"><?= esc($student['matricule'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Classe</label>
                            <p class="title is-5"><?= esc($student['class_name'] ?? $student['class'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                </div>

                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Date de naissance</label>
                            <p class="title is-6"><?= !empty($student['date_of_birth']) ? date('d/m/Y', strtotime($student['date_of_birth'])) : 'N/A' ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Genre</label>
                            <p class="title is-6"><?= esc($student['gender'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Statut</label>
                            <span class="tag is-success"><?= esc($student['status'] ?? 'N/A') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Détails du type de frais -->
    <div class="columns">
        <div class="column">
            <div class="box">
                <h3 class="title is-4">
                    <span class="icon"><i class="fas fa-tags"></i></span>
                    Détails du Type de Frais
                </h3>
                
                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Nom du type de frais</label>
                            <p class="title is-5"><?= esc($feeType['name'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Montant total</label>
                            <p class="title is-5"><?= number_format((float) ($feeType['amount'] ?? $payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Fréquence</label>
                            <span class="tag is-info"><?= !empty($feeType['due_date']) ? 'Planifié' : 'Standard' ?></span>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label class="label">Description</label>
                    <p class="content"><?= esc($feeType['description'] ?? ('Paiement enregistré pour l\'année académique ' . ($payment['academic_year'] ?? $selected_academic_year) . '.')) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations administratives -->
    <div class="columns">
        <div class="column">
            <div class="box">
                <h3 class="title is-4">
                    <span class="icon"><i class="fas fa-cog"></i></span>
                    Informations Administratives
                </h3>
                
                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Enregistré par</label>
                            <p class="title is-6"><?= esc(session()->get('username') ?? 'admin') ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Date de création</label>
                            <p class="title is-6"><?= !empty($payment['created_at']) ? date('d/m/Y H:i:s', strtotime($payment['created_at'])) : 'N/A' ?></p>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label">Dernière modification</label>
                            <p class="title is-6"><?= !empty($payment['updated_at']) ? date('d/m/Y H:i:s', strtotime($payment['updated_at'])) : 'N/A' ?></p>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label class="label">Notes</label>
                    <p class="content"><?= esc($payment['notes'] ?? 'Aucune note disponible.') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des modifications -->
    <div class="columns">
        <div class="column">
            <div class="box">
                <h3 class="title is-4">
                    <span class="icon"><i class="fas fa-history"></i></span>
                    Historique des Modifications
                </h3>
                
                <div class="table-container">
                    <table class="table is-fullwidth is-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Action</th>
                                <th>Utilisateur</th>
                                <th>Détails</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?= !empty($payment['created_at']) ? date('d/m/Y H:i:s', strtotime($payment['created_at'])) : 'N/A' ?></td>
                                <td><span class="tag is-success">Création</span></td>
                                <td><?= esc(session()->get('username') ?? 'admin') ?></td>
                                <td>Paiement initial enregistré</td>
                            </tr>
                            <tr>
                                <td><?= !empty($payment['updated_at']) ? date('d/m/Y H:i:s', strtotime($payment['updated_at'])) : 'N/A' ?></td>
                                <td><span class="tag is-info">Mise à jour</span></td>
                                <td><?= esc(session()->get('username') ?? 'admin') ?></td>
                                <td>Dernière synchronisation du paiement</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="box">
        <div class="columns">
            <div class="column">
                <div class="buttons">
                    <a href="/admin/economat/payments/<?= $payment['id'] ?>/edit" class="button is-warning">
                        <span class="icon"><i class="fas fa-edit"></i></span>
                        <span>Modifier ce paiement</span>
                    </a>
                    <button class="button is-danger" onclick="confirmDelete()">
                        <span class="icon"><i class="fas fa-trash"></i></span>
                        <span>Supprimer</span>
                    </button>
                </div>
            </div>
            <div class="column is-narrow">
                <div class="buttons">
                    <a href="/admin/economat/payments/<?= $payment['id'] ?>/print" class="button is-success" target="_blank">
                        <span class="icon"><i class="fas fa-print"></i></span>
                        <span>Imprimer le reçu</span>
                    </a>
                    <a href="/admin/economat/payments/<?= $payment['id'] ?>/pdf" class="button is-danger">
                        <span class="icon"><i class="fas fa-file-pdf"></i></span>
                        <span>Exporter PDF</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deletePaymentForm" method="POST" style="display:none;" action="/admin/economat/payments/<?= $payment['id'] ?>/delete">
    <?= csrf_field() ?>
</form>

<script>
// Fonction pour confirmer la suppression
function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce paiement ? Cette action est irréversible.')) {
        document.getElementById('deletePaymentForm').submit();
    }
}

// Ajouter des styles pour l'impression
document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        @media print {
            .buttons, .column.is-narrow {
                display: none !important;
            }
            .box {
                border: 1px solid #ccc !important;
                margin-bottom: 20px !important;
            }
        }
    `;
    document.head.appendChild(style);
});
</script>

<?= $this->endSection() ?>
