<!-- Section Head -->
@include("sections.admin.head")
<body>
	<!-- Section Loader -->
	@include("sections.admin.loader")
	<div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
		<!-- Section Menu Haut -->
		@include("sections.admin.menuHaut")

		<!-- Section Menu Gauche -->
        @include("sections.admin.menuGauche")

		<!-- Section Content -->
        <div id="content" class="content">

			<ol class="breadcrumb float-xl-right">
				<li class="breadcrumb-item"><a href="javascript:;" class="btn btn-dark text-white fw-bold" onclick="openAddModal()">
                    <i class="fa fa-plus"></i> &nbsp;
                    Ajouter Experiance</a>
                </li>
                </li>
			</ol>

			<h1 class="page-header">Gestion des Expériences Professionnelles</h1>

			<div class="panel panel-inverse">
				<div class="panel-heading">
					<h4 class="panel-title">Liste des expériences professionnelles</h4>
					<div class="panel-heading-btn">
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
					</div>
				</div>

				<div class="panel-body">
					<table id="data-table-default" class="table table-striped table-bordered table-hover table-td-valign-middle">
						<thead class="bg-dark text-white">
							<tr>
								<th width="1%" class="text-center">#</th>
								<th class="text-nowrap">Poste</th>
								<th class="text-nowrap text-center">Durée</th>
								<th class="text-nowrap">Entreprise</th>
								<th class="text-nowrap">Tâches</th>
								<th class="text-nowrap text-center">État</th>
								<th width="1%" data-orderable="false" class="text-center">Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach($experiences as $experience)
                                <tr class="odd gradeX hover-highlight">
                                    <!-- Numéro d'ordre -->
                                    <td width="1%" class="f-w-600 text-inverse text-center">{{ $loop->iteration }}</td>

                                    <!-- Poste -->
                                    <td class="font-weight-bold">{{ $experience->poste }}</td>

                                    <!-- Durée -->
                                    <td class="text-center">
                                        <span class="badge badge-info badge-pill">
                                            <i class="fa fa-clock"></i> {{ $experience->duree }}
                                        </span>
                                    </td>

                                    <!-- Entreprise -->
                                    <td>
                                        @if($experience->entreprise)
                                            <span class="text-primary">{{ $experience->entreprise->nom }}</span>
                                            <br><small class="text-muted">{{ $experience->entreprise->type }}</small>
                                        @else
                                            <span class="text-muted">Non assigné</span>
                                        @endif
                                    </td>

                                    <!-- Tâches -->
                                    <td>
                                        <span class="text-muted">{{ Str::limit($experience->tache, 60) ?? 'Non renseigné' }}</span>
                                    </td>

                                    <!-- État -->
                                    <td class="text-center">
                                        <span class="badge badge-{{ $experience->etat == 'Actif' ? 'success' : 'danger' }} badge-pill">
                                            <i class="fa fa-{{ $experience->etat == 'Actif' ? 'check-circle' : 'times-circle' }}"></i>
                                            {{ $experience->etat }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td width="1%" class="text-center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-xs btn-warning" title="Modifier"
                                                onclick="openEditModal({{ $experience->id }})"
                                                data-poste="{{ $experience->poste }}"
                                                data-duree="{{ $experience->duree }}"
                                                data-tache="{{ $experience->tache }}"
                                                data-etat="{{ $experience->etat }}"
                                                data-entreprise-id="{{ $experience->entreprise_id }}">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            @if($experience->etat == 'Actif')
                                                <button type="button" class="btn btn-xs btn-danger" title="Désactiver" onclick="confirmDeactivate({{ $experience->id }}, '{{ $experience->poste }}')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-xs btn-success" title="Activer" onclick="confirmActivate({{ $experience->id }}, '{{ $experience->poste }}')">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<!-- Section Config -->
        @include("sections.admin.config")

		<!-- Section scroll to top  -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
	</div>

	<!-- Modal d'édition -->
	<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content bg-dark text-white">
				<div class="modal-header bg-black border-secondary">
					<h5 class="modal-title text-white" id="editModalLabel">
						<i class="fa fa-edit"></i> Modifier l'expérience
					</h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="editForm" method="POST">
					@csrf
					@method('PUT')
					<div class="modal-body bg-white">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_poste" class="form-label text-dark">
										<i class="fa fa-briefcase text-primary"></i> Poste *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-briefcase"></i>
											</span>
										</div>
										<input type="text" class="form-control" id="edit_poste" name="poste" placeholder="Entrez le nom du poste" required>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_duree" class="form-label text-dark">
										<i class="fa fa-clock text-info"></i> Durée *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-info text-white">
												<i class="fa fa-clock"></i>
											</span>
										</div>
										<input type="text" class="form-control" id="edit_duree" name="duree" placeholder="Ex: 2 ans, 6 mois" required>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_entreprise_id" class="form-label text-dark">
										<i class="fa fa-building text-success"></i> Entreprise
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-success text-white">
												<i class="fa fa-building"></i>
											</span>
										</div>
										<select class="form-control" id="edit_entreprise_id" name="entreprise_id">
											<option value="">Sélectionnez une entreprise</option>
											@foreach($entreprises ?? [] as $entreprise)
												<option value="{{ $entreprise->id }}">{{ $entreprise->nom }} ({{ $entreprise->type }})</option>
											@endforeach
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_etat" class="form-label text-dark">
										<i class="fa fa-toggle-on text-primary"></i> État *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-toggle-on"></i>
											</span>
										</div>
										<select class="form-control" id="edit_etat" name="etat" required>
											<option value="">Sélectionnez l'état</option>
											<option value="Actif">Actif</option>
											<option value="Inactif">Inactif</option>
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="edit_tache" class="form-label text-dark">
										<i class="fa fa-tasks text-warning"></i> Tâches
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-tasks"></i>
											</span>
										</div>
										<textarea class="form-control" id="edit_tache" name="tache" rows="4" placeholder="Description des tâches et responsabilités"></textarea>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer bg-dark border-secondary">
						<button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
							<i class="fa fa-times-circle"></i> Annuler
						</button>
						<button type="button" class="btn btn-success btn-lg" onclick="confirmEdit()">
							<i class="fa fa-save"></i> Enregistrer les modifications
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Modal d'ajout -->
	<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content bg-dark text-white">
				<div class="modal-header bg-black border-secondary">
					<h5 class="modal-title text-white" id="addModalLabel">
						<i class="fa fa-plus"></i> Ajouter une nouvelle expérience
					</h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="addForm" method="POST" action="{{ route('experiences.store') }}">
					@csrf
					<div class="modal-body bg-white">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="add_poste" class="form-label text-dark">
										<i class="fa fa-briefcase text-primary"></i> Poste *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-briefcase"></i>
											</span>
										</div>
										<input type="text" class="form-control" id="add_poste" name="poste" placeholder="Entrez le nom du poste" required>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="add_duree" class="form-label text-dark">
										<i class="fa fa-clock text-info"></i> Durée *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-info text-white">
												<i class="fa fa-clock"></i>
											</span>
										</div>
										<input type="text" class="form-control" id="add_duree" name="duree" placeholder="Ex: 2 ans, 6 mois" required>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="add_entreprise_id" class="form-label text-dark">
										<i class="fa fa-building text-success"></i> Entreprise
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-success text-white">
												<i class="fa fa-building"></i>
											</span>
										</div>
										<select class="form-control" id="add_entreprise_id" name="entreprise_id">
											<option value="">Sélectionnez une entreprise</option>
											@foreach($entreprises ?? [] as $entreprise)
												<option value="{{ $entreprise->id }}">{{ $entreprise->nom }} ({{ $entreprise->type }})</option>
											@endforeach
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="add_etat" class="form-label text-dark">
										<i class="fa fa-toggle-on text-primary"></i> État *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-toggle-on"></i>
											</span>
										</div>
										<select class="form-control" id="add_etat" name="etat" required>
											<option value="">Sélectionnez l'état</option>
											<option value="Actif">Actif</option>
											<option value="Inactif">Inactif</option>
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="add_tache" class="form-label text-dark">
										<i class="fa fa-tasks text-warning"></i> Tâches
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-tasks"></i>
											</span>
										</div>
										<textarea class="form-control" id="add_tache" name="tache" rows="4" placeholder="Description des tâches et responsabilités"></textarea>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer bg-dark border-secondary">
						<button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
							<i class="fa fa-times-circle"></i> Annuler
						</button>
						<button type="submit" class="btn btn-success btn-lg">
							<i class="fa fa-plus"></i> Ajouter l'expérience
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

    <!-- Section Script -->
    @include("sections.admin.script")

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<style>
		/* Améliorations du design du tableau */
		.table-hover tbody tr:hover {
			background-color: #f8f9fa !important;
			transform: scale(1.01);
			transition: all 0.2s ease;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}

		.badge-pill {
			border-radius: 50rem;
			padding: 0.5em 1em;
		}

		.table thead th {
			border-bottom: 2px solid #dee2e6;
			font-weight: 600;
			text-align: center;
			font-size: 0.9rem;
			letter-spacing: 0.3px;
		}

		.table tbody td {
			vertical-align: middle;
			padding: 1rem 0.75rem;
		}

		.btn-group .btn {
			margin: 0 2px;
			border-radius: 4px;
		}

		.text-muted {
			color: #6c757d !important;
		}

		.font-weight-bold {
			font-weight: 600 !important;
		}

		/* Animation pour les badges */
		.badge {
			transition: all 0.3s ease;
		}

		.badge:hover {
			transform: translateY(-2px);
			box-shadow: 0 4px 8px rgba(0,0,0,0.2);
		}

		/* Améliorations du modal */
		.modal-content {
			border-radius: 15px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.3);
		}

		.modal-header {
			border-radius: 15px 15px 0 0;
		}

		.modal-footer {
			border-radius: 0 0 15px 15px;
		}

		.input-group-text {
			border: none;
			font-weight: 600;
		}

		.form-control {
			border-left: none;
			border-radius: 0 5px 5px 0;
		}

		.form-control:focus {
			border-color: #80bdff;
			box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
		}

		.input-group-prepend .input-group-text {
			border-radius: 5px 0 0 5px;
		}

		.btn-lg {
			padding: 12px 24px;
			font-size: 16px;
			border-radius: 8px;
		}

		.form-label {
			font-weight: 600;
			margin-bottom: 8px;
		}

		.form-label i {
			margin-right: 8px;
		}

		/* Animation pour les champs */
		.form-control {
			transition: all 0.3s ease;
		}

		.form-control:focus {
			transform: translateY(-2px);
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
		}
	</style>

	<script>
		function openEditModal(id) {
			// Récupérer le bouton cliqué
			var button = event.target.closest('button');

			// Récupérer les données depuis les attributs data
			var poste = button.getAttribute('data-poste');
			var duree = button.getAttribute('data-duree');
			var tache = button.getAttribute('data-tache');
			var etat = button.getAttribute('data-etat');
			var entrepriseId = button.getAttribute('data-entreprise-id');

			// Remplir le formulaire avec les données
			document.getElementById('edit_poste').value = poste || '';
			document.getElementById('edit_duree').value = duree || '';
			document.getElementById('edit_tache').value = tache || '';
			document.getElementById('edit_etat').value = etat || '';
			document.getElementById('edit_entreprise_id').value = entrepriseId || '';

			// Mettre à jour l'action du formulaire
			document.getElementById('editForm').action = '/admin/experiences/' + id;

			// Afficher le modal
			$('#editModal').modal('show');
		}

		function openAddModal() {
			// Réinitialiser le formulaire
			document.getElementById('addForm').reset();

			// Afficher le modal
			$('#addModal').modal('show');
		}

		// Fonction de confirmation pour désactiver une expérience
		function confirmDeactivate(id, poste) {
			Swal.fire({
				title: 'Êtes-vous sûr ?',
				text: `Voulez-vous vraiment désactiver l'expérience "${poste}" ?`,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Oui, désactiver !',
				cancelButtonText: 'Annuler'
			}).then((result) => {
				if (result.isConfirmed) {
					// Créer un formulaire temporaire pour l'envoi
					var form = document.createElement('form');
					form.method = 'POST';
					form.action = '/admin/experiences/' + id;

					var csrfToken = document.createElement('input');
					csrfToken.type = 'hidden';
					csrfToken.name = '_token';
					csrfToken.value = '{{ csrf_token() }}';

					var methodField = document.createElement('input');
					methodField.type = 'hidden';
					methodField.name = '_method';
					methodField.value = 'DELETE';

					form.appendChild(csrfToken);
					form.appendChild(methodField);
					document.body.appendChild(form);
					form.submit();
				}
			});
		}

		// Fonction de confirmation pour activer une expérience
		function confirmActivate(id, poste) {
			Swal.fire({
				title: 'Activer l\'expérience',
				text: `Voulez-vous activer l'expérience "${poste}" ?`,
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#28a745',
				cancelButtonColor: '#6c757d',
				confirmButtonText: 'Oui, activer !',
				cancelButtonText: 'Annuler'
			}).then((result) => {
				if (result.isConfirmed) {
					// Créer un formulaire temporaire pour l'envoi
					var form = document.createElement('form');
					form.method = 'POST';
					form.action = '/admin/experiences/' + id + '/activate';

					var csrfToken = document.createElement('input');
					csrfToken.type = 'hidden';
					csrfToken.name = '_token';
					csrfToken.value = '{{ csrf_token() }}';

					var methodField = document.createElement('input');
					methodField.type = 'hidden';
					methodField.name = '_method';
					methodField.value = 'PATCH';

					form.appendChild(csrfToken);
					form.appendChild(methodField);
					document.body.appendChild(form);
					form.submit();
				}
			});
		}

		// Fonction de confirmation pour modifier une expérience
		function confirmEdit() {
			// Récupérer le poste depuis le formulaire
			var poste = document.getElementById('edit_poste').value;

			Swal.fire({
				title: 'Confirmer la modification',
				text: `Voulez-vous enregistrer les modifications pour l'expérience "${poste}" ?`,
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#28a745',
				cancelButtonColor: '#6c757d',
				confirmButtonText: 'Oui, enregistrer !',
				cancelButtonText: 'Annuler'
			}).then((result) => {
				if (result.isConfirmed) {
					// Soumettre le formulaire
					document.getElementById('editForm').submit();
				}
			});
		}
	</script>
</body>
</html>

