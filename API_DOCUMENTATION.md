# Documentation API

## Authentification

Toutes les routes nécessitent une authentification via Laravel Sanctum.

## Endpoints

### Dashboard

#### GET /
Affiche le tableau de bord de l'utilisateur connecté.

**Réponse:**
- Vue dashboard avec statistiques

---

### Demandes d'Absence

#### GET /absence
Liste toutes les demandes d'absence de l'utilisateur connecté.

**Réponse:**
- Vue avec liste des absences

#### POST /demande
Créer une nouvelle demande d'absence.

**Paramètres:**
```json
{
  "type": "string (required)",
  "motif": "string (optional)",
  "date_debut": "date (required, format: Y-m-d)",
  "date_fin": "date (required, after_or_equal:date_debut)",
  "justificatif": "file (optional, pdf|jpg|jpeg|png, max:2MB)"
}
```

**Réponse:**
- Redirection vers /absence avec message de succès

#### PUT /demande/{id}
Mettre à jour une demande d'absence.

**Paramètres:** Identiques à POST /demande

**Réponse:**
- Redirection vers /absence avec message de succès

#### DELETE /demande/{id}
Supprimer une demande d'absence.

**Réponse:**
- Redirection vers /absence avec message de succès

---

### Demandes de Congé

#### GET /store
Affiche le formulaire de création de demande de congé.

**Réponse:**
- Vue du formulaire

#### GET /leave-requests
Liste toutes les demandes de congé de l'utilisateur connecté.

**Réponse:**
- Vue avec liste des demandes

#### POST /leave-requests
Créer une nouvelle demande de congé.

**Paramètres:**
```json
{
  "leave_type": "string (required)",
  "start_date": "date (required, after_or_equal:today)",
  "start_time": "time (optional, format: H:i)",
  "end_date": "date (required, after_or_equal:start_date)",
  "end_time": "time (optional, format: H:i)",
  "comment": "string (optional, max:1000)",
  "attachment": "file (optional, pdf|jpeg|png, max:2MB)",
  "priority_level": "integer (optional, 0-5)"
}
```

**Réponse:**
- Redirection vers /leave-requests avec message de succès

#### GET /leave-requests/{leaveRequest}
Afficher les détails d'une demande de congé.

**Réponse:**
- Vue avec détails de la demande

#### PUT /leave-requests/{leaveRequest}/approve
Approuver une demande de congé (Manager uniquement).

**Réponse:**
- Redirection avec message de succès

#### PUT /leave-requests/{leaveRequest}/reject
Rejeter une demande de congé (Manager uniquement).

**Paramètres:**
```json
{
  "rejection_reason": "string (required)"
}
```

**Réponse:**
- Redirection avec message de succès

#### DELETE /leave-requests/{leaveRequest}
Supprimer une demande de congé.

**Réponse:**
- Redirection vers /leave-requests avec message de succès

---

## Codes de statut

- 200: Succès
- 302: Redirection
- 403: Accès interdit
- 404: Ressource non trouvée
- 422: Erreur de validation

## Messages d'erreur

Les erreurs de validation retournent un objet JSON avec les champs en erreur:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": [
      "Error message"
    ]
  }
}
```

## Exemples

### Créer une demande d'absence

```bash
curl -X POST http://localhost:8000/demande \
  -H "Content-Type: multipart/form-data" \
  -F "type=Absence Maladie" \
  -F "motif=Grippe" \
  -F "date_debut=2025-02-10" \
  -F "date_fin=2025-02-12" \
  -F "justificatif=@certificat.pdf"
```

### Créer une demande de congé

```bash
curl -X POST http://localhost:8000/leave-requests \
  -H "Content-Type: multipart/form-data" \
  -F "leave_type=Congé Annuel" \
  -F "start_date=2025-03-01" \
  -F "end_date=2025-03-15" \
  -F "comment=Vacances d'été" \
  -F "priority_level=3"
```
