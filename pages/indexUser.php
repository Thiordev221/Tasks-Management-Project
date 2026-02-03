<?php
include_once 'includes/header.php';
include_once 'includes/navbar.php';
include_once 'includes/sidebar.php';
include_once 'traitements/requete.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Ajouter un utilisateur</h5>
                </div>
                <div class="card-body">
                    <form action="traitements/action.php" method="POST">
                        <input type="hidden" name="action" value="<?= $utilisateur_a_modifier ? "modifier" : "ajouter" ?>">

                    <?php if ($utilisateur_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $utilisateur_a_modifier['id'] ?>">
                    <?php endif; ?>
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required>
                        </div>

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>

                        <div class="mb-3">
                            <label for="login" class="form-label">Login</label>
                            <input type="text" class="form-control" id="login" name="login" required>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">-- Sélectionner un rôle --</option>
                                <option value="ADMIN">Admin</option>
                                <option value="USER">User</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success"><?= 
                            $utilisateur_a_modifier ? 'Mettre à jour' : 'Ajouter'
                            ?></button>
                            <?php
                                if($utilisateur_a_modifier){
                                    echo '<a href="index.php" class="btn btn-secondary">Annuler</a>';
                                }
                            ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid text-center mt-4 mb-4">
    <h2>Liste des utilisateurs</h2>
    <div class="container">

    <table class="table table-bordered">
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Login</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
            <?php
        foreach ($users as $user) {
            echo '<tr>
                    <td>' . htmlspecialchars($user['prenom']) . '</td>
                    <td>' . htmlspecialchars($user['nom']) . '</td>
                    <td>' . htmlspecialchars($user['login']) . '</td>
                    <td>' . htmlspecialchars($user['role']) . '</td>
                    <td>
                        <a href="indexUser.php?id=' . $user['id'] . '" class="btn btn-sm btn-warning">Modifier</a>
                        <a href="traitements/action.php?action=supprimer&id=' . $user['id'] . '" class="btn btn-sm btn-danger">Supprimer</a>
                        </td>
                        </tr>';
                        }
                        ?>
    </table>
</div>
</div>

<?php
include_once 'includes/footer.php';
?>
