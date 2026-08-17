# 📓 Journal de Développement (DEVLOG)
**DIA & FATOUMATA BINETOU** 
**Projet** : StoreManager Pro (ERP PHP/POO)  

---

## 1. Suivi Chronologique des Phases

### 🌃 [Vendredi - Phase 1] : Conception & BDD Fallback
- **18h 23H** : 
- **DIAGRAMME DE CLASSE ET DIAGRAMME DE USES CASES** : 
- ** la principale difficulté  a été rencontrée lors de la modélisation  DIAGRAMME DE CAS D UTILISATION au début, le NavBar
était mon probléme parce que j'avais considére le menu comme USECASES principal  C'est a dire que javais confondus les actions de l acteur avec les ecrans

c'est en discutant avec mes camarade de classe que j ai realiser que le menu(le tableau de bord,vente/POS,GESTION DETTE,APPROVISSIONNEMENT,PRODUITS & TIERS),ne pouvait pas etre un USESCASE principal parceque un diagramme de usescase est l action concrétes que l utilisateur peut realiser dans le  systeme j'ai passer plus 1h a reflechir sur comment conceptualiser le diagramme de usecase 

Apres j'ai commencer a definir les usescase principal de L acteur admins en mettant comme usesCASE principal les differente actions qu il pouvait faire comme enregister vente/ lister vente /enregister approvissionnement / lister Client avec les relations <<include>> et <<extend>> j ai fait la meme chose pour les autres acteurs sans oublier que ce que les autres acteurs peut faires l admis aussi peut le faire


pour le diagramme de classe j ai pas eut de probleme ** : 

- **23h 00H:30** : 
- - **J'ai  creer une base de donne que j'ai appeler storemanager en suite j'ai creer un fichier shema.sql par la suite j'ai creer les  tables avec les cles etrangéres et les contrainte check  apres jai fait des recherches sur sqlite  jai installer extension sur mon VS Code apres jai creer les fichiers ** : 
- 
- ** la principale difficulté  a été rencontrée lors des recherche sur sqlite j'ai toujours pas bien compris mais je vais me documenter  faire des recherche pour mieux comprendre afin de bien  pouvoir faire la suite du projet inshallah** : 


j avait fait un 1commit A 23H mais lors de mon deusieme commit je me suis rendu compte que le dossier docs ne s ouvrait pas sur github et aussi que le second commit ne passer pas jai creer un nouveau repositorie jai fait des recherche pourkoi sa marcher pas et jai trouver qu en realiter le dossier /docs/ contener  lui-même un dépôt Git raison pour laquel sa passer pas jai taper cette commande  rm -rf docs/.git pour supprimer le git interne au dossier docs ensuite git rm -r --cached docs pour Retirer l'entrée d'index actuelle ensuite  git add docs
git status pour  Ré-ajouter normalement git commit -m "Initial commit"  pour le  commit normalement 

### 🌃 [Vendredi - Phase 1] : Conception & BDD Fallback
- **1H a samedi 12H** : 
- - **ce qui a ete fait Singleton Database & Fallback Automatique** : 
- ** la principale difficulté  cest que j avais pas compris le principe du singleton et le fonctionnement de sqlite  jai passer la plupart du temps a faire des recherche sur comment sqlite fonctionner son utiliter cest par la suite que jai compris que  sqlite est un moteur de base de donner mais contrairement a POSTGRESQL il ne fonctionne pas comme un serveur  mais c'est juste un fichier qui contient toute la base de donner en gros sqlite   cest juste une base de donner de secours que se lance directement si la base de donne principal se plante ou est en  panne.
- pour le principe de singleton jai compris qu'un Singleton garantit qu'une classe ne peut avoir qu'un seul objet créé, dans toute l'application, peu importe combien de fois on le demande cest a dire il evite de creer dautre connexion pour rien et evite que  certain partie du projet utilises des connexion differentes** 
## ☀️ [Samedi - Phase 2] : POO, Repositories & Ventes POS
- **14h 17h** : 
- **Ce qui a été fait  est j ai fait des recherche sur la creation des entity avec l encapsulation ** : 
- **en vrai j ai pas rencontrer de difficultee mais cetait plutot un notion inconnue  donc jai du faire des recherche sur  l encapsulation et sa m as permit de savoir  qu il consiste a rendre toute les entites privee c est a dire  que l object est visible et accessible qu a l interieure de la classe  j ai aussi apres de nouveaux  notion comme getters et setters
- getter:lit la valeur d'une propriété privée, sans la modifier,
- setter ecrit a valeur d'une propriété privée, généralement après avoir vérifié que la nouvelle valeur est valide 
en  gros ces deux methodes rendre l encapsulation possible** 


**17h 20h** : 
- **Ce qui a été fait  la repositories de produits client et fournisseur  en regardant l ecran des produits et tiers kon peut savegarder un produits un  clients et un fournisseur et de les lister c est sur ca que je me suis baser pour faire mes repotories j ai aussi fait un recherche par id  ** : 
- **en vrai j ai pas rencontrere de probleme  sur cette partie sama permis aussi de bien comprendre les methode getter et setter et comment les utilisers**

**23h a dimanche 17h** : 
- **Ce qui a été fait  Service Métier Vente POS & Transaction SQL   jai d'abord commencer par creer la class SessionManager et y mettre les fonction qui va avec ensuite je suis aller dans vente service pour creer la fonction qui me permet de gerer le panier  ** :
   
- ** le principal probleme que j ai rencontrer au debut c est que javais pas compris la Programmation Orienté Objet du coup javais un probleme pour avancer ensuite j ai realiser aussi que j avais pas compris la relation de composition(Transaction SQL) j ai du faire un pause sur le projet et aller apprendre La programmation Orienté Objet c est la raison pour laquelle j avancer pas sur le projet
- 
- 23h
- depuis je suis entrain de  d apprendre la POO les bases et ensuite j essaye d appliquer ce jai compris par rapport au mini  projet kon fesait en classe c est raison pour laquelle j ai mis en pause le projet pour bien comprendre les base  durant la nuit je ferais de mon maximum pour avancer sur le projet inshallah **
