Vagrant.configure("2") do |config|
  config.vm.box = "ubuntu/jammy64"

  # 1. Le Serveur Principal 
  config.vm.define "serveur_principal" do |principal|
    principal.vm.hostname = "srv-node-01"
    principal.vm.network "private_network", ip: "192.168.50.11"
    principal.vm.network "forwarded_port", guest: 80, host: 8080
    principal.vm.provider "virtualbox" do |vb|
      vb.name = "Coursero-Web-1" # NOM MODIFIÉ ICI
      vb.memory = "1024" 
      vb.cpus = 1
    end
    principal.vm.provision "shell", inline: <<-SHELL
      apt-get update
      apt-get install -y apache2 php libapache2-mod-php mariadb-server python3 gcc
    SHELL
  end

  # 2. Le Serveur Secondaire 
  config.vm.define "serveur_secondaire" do |secondaire|
    secondaire.vm.hostname = "srv-node-02"
    secondaire.vm.network "private_network", ip: "192.168.50.12"
    secondaire.vm.provider "virtualbox" do |vb|
      vb.name = "Coursero-Web-2" # NOM MODIFIÉ ICI
      vb.memory = "1024"
      vb.cpus = 1
    end
    secondaire.vm.provision "shell", inline: <<-SHELL
      apt-get update
      apt-get install -y apache2 php libapache2-mod-php mariadb-server python3 gcc
    SHELL
  end

  # 3. Le Répartiteur 
  config.vm.define "repartiteur" do |repartiteur|
    repartiteur.vm.hostname = "lb-proxy"
    repartiteur.vm.network "private_network", ip: "192.168.50.10"
    repartiteur.vm.provider "virtualbox" do |vb|
      vb.name = "Coursero-Proxy" # NOM MODIFIÉ ICI
      vb.memory = "512" 
    end
    repartiteur.vm.provision "shell", inline: <<-SHELL
      apt-get update
      apt-get install -y haproxy
    SHELL
  end
end