#  Projet Coursero - Infrastructure Web Haute Disponibilité & Correction Automatisée

**Projet d'Infrastructure Linux - B3 SUPINFO**

Ce projet met en place une infrastructure complète et résiliente pour une plateforme de dépôt de code étudiant ("Coursero"). Il intègre un système de répartition de charge (Load Balancing), une redondance des serveurs web, et un robot de correction automatisé via des tâches planifiées (Cron).


##  Architecture et Rôle des Machines

L'infrastructure est déployée via **Vagrant** et se compose de 3 machines virtuelles (Ubuntu 22.04) 
1. **`repartiteur` (192.168.50.10)** : Load Balancer (HAProxy).
2. **`serveur_principal` (192.168.50.11)** : Nœud Web 1 (Apache/PHP), Base de données (MariaDB) et Script de correction.
3. **`serveur_secondaire` (192.168.50.12)** : Nœud Web 2 de secours (Apache/PHP).

##  Base de données et Dépendances

Pour assurer la liaison entre l'interface web et la base de données, l'infrastructure inclut :
* **MariaDB** : Installée sur les nœuds web pour stocker l'historique des soumissions. 
* **`init_db.sql`** : Script SQL contenant la structure de la base de données et la création de l'utilisateur. Pour initialiser la base sur un serveur vierge, il suffit de taper : `sudo mysql < init_db.sql`.
Une base `coursero` et un utilisateur sécurisé `coursero_app` ont été provisionnés.
* **php-mysql** : L'extension a été installée sur les deux serveurs web (`sudo apt-get install php-mysql -y`) pour permettre à PDO de communiquer avec MariaDB.

---

##  Placement des fichiers de configuration

Pour que l'infrastructure fonctionne, les fichiers fournis dans cette archive doivent être placés aux endroits suivants sur les machines virtuelles :

* **`index.php`** : À placer dans `/var/www/html/` sur le `serveur_principal` et le `serveur_secondaire`. Remplace la page Apache par défaut.
* **`corrector.sh`** : À placer dans `/opt/` sur le `serveur_principal`. Il doit être rendu exécutable (`chmod +x`) et est appelé toutes les minutes par un Cron job (`* * * * * bash /opt/corrector.sh`).
* **Dossier d'uploads** : Un dossier `/var/www/uploads/` a été créé sur les serveurs web, avec les droits `www-data:www-data` pour l'enregistrement des fichiers Python.


## 🔧 Résolution d'incidents (Troubleshooting)

### 1. Configuration du Répartiteur (HAProxy)
**Problème :** HAProxy tournait bien mais renvoyait une erreur `Connection refused` sur le port 80.
**Solution :** Édition du fichier `/etc/haproxy/haproxy.cfg` pour forcer l'écoute sur le port 80 et distribuer le trafic en "Round Robin" :
```
frontend coursero_front
    bind *:80
    default_backend coursero_back

backend coursero_back
    balance roundrobin
    server web1 192.168.50.11:80 check
    server web2 192.168.50.12:80 check
```

### 2. Souplesse du script de correction Python
**Problème :** Le robot notait `0` des codes justes à cause des retours à la ligne invisibles (`\r\n`) de Windows.
**Solution :** Utilisation de `diff -qw $USER_OUTPUT $REF_OUTPUT` dans le script Bash. Le `-w` ignore les espaces et sauts de ligne, rendant la correction multiplateforme.

## Commandes de test pour l'évaluation

### Test 1 : Vérifier la Haute Disponibilité (Load Balancing)
Connectez-vous sur le `repartiteur` (`vagrant ssh repartiteur`) et lancez cette boucle pour interroger le site 4 fois de suite :
```bash
for i in {1..4}; do curl -s http://localhost | grep "<h2>"; done
```
**Résultat :** L'affichage alternera entre le titre normal (Serveur 1) et `<span class="badge">Serveur 2</span>`.

### Test 2 : Tester la Correction Automatisée
1. Ouvrez un navigateur web et accédez au répartiteur : http://192.168.50.10
(Si un tunnel SSH est requis : vagrant ssh repartiteur -- -L 8889:127.0.0.1:80 puis accédez à http://127.0.0.1:8889)
2. Le site "Coursero" s'affiche.
3. Remplissez le formulaire et envoyez le fichier **`test.py`** (fourni dans cette archive).
4. Connectez-vous sur le `serveur_principal` (`vagrant ssh serveur_principal`) et surveillez la base de données :
```bash
sudo mysql -e "SELECT id, user_email, language, status, grade FROM coursero.submissions;"
```
**Résultat :** Après le passage du Cron job (max 60s), le statut passera de `awaiting correction` à `scored`, avec la note de `100`.

---
*Auteur : Abdoul Ganiyou Kader Mahamadou - Supinfo  Campus de Lille*
*Auteur : Sié Abdoul-Rahim KIGNAMAN-SORO - Supinfo Campus de Lille*
```