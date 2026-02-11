# Changelog

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

## [1.0.0] - 2025-02-07

### Ajouté
- ✅ Système d'authentification avec Laravel Jetstream
- ✅ Gestion des demandes de congés
- ✅ Gestion des demandes d'absences
- ✅ Tableau de bord avec statistiques
- ✅ Upload de justificatifs/pièces jointes
- ✅ Système d'approbation/rejet des demandes
- ✅ Policies pour l'autorisation
- ✅ Validation des formulaires
- ✅ Middleware d'authentification
- ✅ Middleware de vérification des rôles
- ✅ Services pour la logique métier
- ✅ Helpers pour fonctions utilitaires
- ✅ Tests unitaires et fonctionnels
- ✅ Factories pour les tests
- ✅ Seeders pour données de test
- ✅ Configuration des types de congés/absences
- ✅ Documentation API
- ✅ Guide de déploiement
- ✅ README complet

### Modèles
- User (avec relations)
- Demandes (demandes d'absence)
- LeaveRequest (demandes de congé)
- AbsenceRequest (alias pour absence_requests)

### Contrôleurs
- DashboardController
- DemandeController
- LeaveRequestController
- AbsenceController

### Routes
- Dashboard: GET /
- Absences: GET /absence, POST /demande, PUT /demande/{id}, DELETE /demande/{id}
- Congés: GET /store, GET /leave-requests, POST /leave-requests, etc.

### Sécurité
- Protection CSRF
- Validation des données
- Autorisation via Policies
- Middleware d'authentification
- Stockage sécurisé des fichiers

### Interface
- Design responsive
- Mode sombre/clair
- Animations CSS
- Interface intuitive

## [À venir]

### Version 1.1.0
- [ ] Notifications par email
- [ ] Système de rappels
- [ ] Export PDF des demandes
- [ ] Calendrier des absences
- [ ] Statistiques avancées pour managers
- [ ] API REST complète
- [ ] Application mobile

### Version 1.2.0
- [ ] Gestion des équipes
- [ ] Workflow d'approbation multi-niveaux
- [ ] Intégration avec calendrier externe
- [ ] Rapports personnalisables
- [ ] Historique des modifications
- [ ] Commentaires sur les demandes

### Améliorations futures
- [ ] Système de solde de congés automatique
- [ ] Gestion des jours fériés
- [ ] Planification des absences
- [ ] Dashboard manager
- [ ] Notifications en temps réel
- [ ] Chat intégré
- [ ] Intégration RH
