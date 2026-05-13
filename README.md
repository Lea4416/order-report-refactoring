## Instalation

### 1 Prérequis
- language utilisé PHP 8.4

## 2 Commandes 
Il n'y a aucune commende a faire

# Execution
Il faut mettre le fichier dans un serveur PHP et un environement adapter

# Commande pour lancer les tests

Je sais pas faire de tests et me suis arreter a la refactorisation des fonctions.

#### **3. Choix de Refactoring**

Mon objectifs est de savoir a quoi sert chaque fonction et de les ranger.

### Architecture Choisi 

- J'ai identifiés plusieurs entité et je les ai agrémenter des fonction correcpondante
- Le fichier Core/DP.php permet d'avoir les données toujours disponible
- Le controller pertmet d'envoyer a la vue les fonction et de les afficher
- La vue poermet d'afficher les informations

## Limitations et Amélioration future

- Les fonction dans le models gestions son brutes. Il faudrais les liée au commandes et verifier leur traitement.
-La fonction promotions qui permet de reliée les quantité a une promotions

### Compromise Assumés
- Réliée la base de données et avoir de l'affichage : Je voulais reliée les fonctions a la base de données et pouvoir voir les résultats.
- Choix des fonction que j'allais traiter en premier : des fonctions que je comprennais et ou je savais quoi faire.
- Envoyant le temps qui me resterais et que je bloquais sur des fonction j'ai préférere rendre un projet commanté et fini meême si il y avais quye quelques focntions reliées

### Pistes d'Amélioration Future

- Revoir l'interface graphique
- Refaire fonctionnées les fonction beuger
- Passer en base de données NOSQL
- Permettre l'ajout la modification et la suppression des données
- Faires les test