# Guide de Contribution

Merci de votre intérêt pour contribuer au projet de Gestion des Congés et Absences !

## Comment contribuer

### Signaler un bug

1. Vérifiez que le bug n'a pas déjà été signalé dans les Issues
2. Créez une nouvelle Issue avec le label "bug"
3. Décrivez le bug de manière détaillée :
   - Étapes pour reproduire
   - Comportement attendu
   - Comportement observé
   - Captures d'écran si applicable
   - Version de PHP, Laravel, navigateur

### Proposer une fonctionnalité

1. Créez une Issue avec le label "enhancement"
2. Décrivez la fonctionnalité proposée
3. Expliquez pourquoi elle serait utile
4. Attendez les retours avant de commencer le développement

### Soumettre une Pull Request

1. **Fork le projet**
```bash
git clone https://github.com/votre-username/projet.git
cd projet
```

2. **Créer une branche**
```bash
git checkout -b feature/ma-nouvelle-fonctionnalite
```

3. **Faire vos modifications**
   - Suivez les conventions de code Laravel
   - Ajoutez des tests si nécessaire
   - Documentez votre code

4. **Tester vos modifications**
```bash
php artisan test
```

5. **Commit vos changements**
```bash
git add .
git commit -m "feat: ajout de ma nouvelle fonctionnalité"
```

6. **Push vers votre fork**
```bash
git push origin feature/ma-nouvelle-fonctionnalite
```

7. **Créer une Pull Request**
   - Décrivez vos changements
   - Référencez les Issues liées
   - Attendez la revue de code

## Standards de code

### PHP
- Suivre PSR-12
- Utiliser les type hints
- Documenter les méthodes publiques
- Noms de variables en camelCase
- Noms de classes en PascalCase

### Commits
Utiliser les préfixes conventionnels :
- `feat:` Nouvelle fonctionnalité
- `fix:` Correction de bug
- `docs:` Documentation
- `style:` Formatage
- `refactor:` Refactorisation
- `test:` Tests
- `chore:` Maintenance

### Tests
- Écrire des tests pour les nouvelles fonctionnalités
- Maintenir une couverture de code > 70%
- Tester les cas limites

### Documentation
- Mettre à jour le README si nécessaire
- Documenter les nouvelles routes dans API_DOCUMENTATION.md
- Ajouter des commentaires pour le code complexe

## Structure des branches

- `main` : Production
- `develop` : Développement
- `feature/*` : Nouvelles fonctionnalités
- `fix/*` : Corrections de bugs
- `hotfix/*` : Corrections urgentes

## Revue de code

Toutes les Pull Requests seront revues selon ces critères :
- ✅ Code propre et lisible
- ✅ Tests passants
- ✅ Documentation à jour
- ✅ Pas de conflits
- ✅ Respect des conventions

## Questions

Pour toute question, n'hésitez pas à :
- Ouvrir une Issue
- Contacter les mainteneurs
- Consulter la documentation Laravel

Merci de contribuer ! 🎉
