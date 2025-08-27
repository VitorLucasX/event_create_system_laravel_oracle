🚀 Gerenciador de Eventos com Laravel e Oracle
Uma plataforma robusta para criação e gerenciamento de eventos, desenvolvida com o poder do ecossistema Laravel e a confiabilidade do banco de dados Oracle. O sistema permite que usuários se cadastrem, criem seus próprios eventos, e participem de eventos criados por outros usuários.

📖 Sobre o Projeto
Este projeto foi criado como uma solução completa para o gerenciamento de eventos sociais ou corporativos. A principal funcionalidade é permitir que um usuário (organizador) crie um evento com detalhes específicos, como data, local e descrição. Outros usuários podem então visualizar esses eventos e confirmar sua presença, facilitando a interação e o planejamento.

O sistema conta com um sistema de autorização que garante que apenas o criador de um evento possa editá-lo ou excluí-lo.

✨ Funcionalidades Principais
🔒 Autenticação de Usuários: Sistema completo de Registro e Login.

📅 Criação de Eventos: Formulário detalhado para criar novos eventos (título, descrição, data, local, etc.).

✏️ Gerenciamento de Eventos: O dono do evento pode facilmente editar os detalhes ou excluir o evento.

🔐 Controle de Acesso: Validações de segurança para garantir que apenas o proprietário do evento possa realizar ações de gerenciamento.

✅ Confirmação de Presença: Usuários podem visualizar eventos e confirmar sua participação com um único clique.

👀 Listagem e Visualização: Páginas para listar todos os eventos disponíveis e visualizar os detalhes de cada um.

👤 Painel do Usuário: Uma área onde o usuário pode ver os eventos que criou e aqueles em que confirmou presença.

🛠️ Tecnologias Utilizadas
Backend: PHP 8.1+ / Laravel 10.x

Frontend: Laravel Blade

Banco de Dados: Oracle Database

Gerenciador de Dependências: Composer

📋 Pré-requisitos
Antes de começar, garanta que seu ambiente de desenvolvimento ou servidor possua os seguintes softwares instalados e configurados:

Servidor Web: Apache ou Nginx

PHP: versão 8.1 ou superior, com as seguintes extensões:

oci8 (para conexão com o Oracle)

pdo_oci

mbstring

xml

curl

fileinfo

Composer: Instalador do Composer

Oracle Instant Client: O driver da Oracle precisa estar instalado e configurado no seu sistema para que o PHP possa se comunicar com o banco de dados.

Git

⚙️ Instalação e Configuração
Siga os passos abaixo para configurar o ambiente de desenvolvimento local. Este guia assume um ambiente de servidor tradicional (sem Docker).

1. Clonar o Repositório

Bash

git clone https://github.com/seu-usuario/seu-repositorio.git
cd seu-repositorio
2. Instalar as Dependências do PHP

Bash

composer install
3. Configurar o Arquivo de Ambiente

Copie o arquivo de exemplo .env.example para .env. Este arquivo conterá suas configurações de ambiente, como as credenciais do banco de dados.

Bash

cp .env.example .env
Agora, abra o arquivo .env com seu editor de texto preferido e atualize as seguintes variáveis, especialmente as do banco de dados Oracle:

Snippet de código

APP_NAME="Gerenciador de Eventos"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

# ... outras configurações ...

# --- CONFIGURAÇÃO DO BANCO DE DADOS ORACLE ---
DB_CONNECTION=oracle
DB_HOST=127.0.0.1
DB_PORT=1521
DB_DATABASE=XE        # SID ou Service Name do seu Oracle
DB_USERNAME=seu_usuario_oracle
DB_PASSWORD=sua_senha_oracle
4. Gerar a Chave da Aplicação

Este comando irá preencher a variável APP_KEY no seu arquivo .env.

Bash

php artisan key:generate
5. Executar as Migrations

Para criar todas as tabelas necessárias no banco de dados Oracle:

Bash

php artisan migrate
Opcionalmente, se você criou seeders para popular o banco com dados iniciais:

Bash

php artisan db:seed
6. Criar o Link Simbólico de Armazenamento

Para que os arquivos públicos (como imagens de perfil, etc.) fiquem acessíveis:

Bash

php artisan storage:link
7. Configuração do Servidor Web (Apache/Nginx)

Você precisa configurar seu servidor web para apontar para a pasta public do projeto. Esta é a porta de entrada da aplicação e garante mais segurança.

Exemplo para Apache (em um Virtual Host):

Apache

<VirtualHost *:80>
    ServerName seu-projeto.test
    DocumentRoot "/caminho/para/seu-projeto/public"
    <Directory "/caminho/para/seu-projeto/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
Exemplo para Nginx (em um server block):

Nginx

server {
    listen 80;
    server_name seu-projeto.test;
    root /caminho/para/seu-projeto/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock; # Verifique o caminho do seu PHP-FPM
    }
}
Lembre-se de reiniciar seu serviço Apache ou Nginx após a configuração.

8. Permissões de Pasta

O servidor web precisa de permissão de escrita nas pastas storage e bootstrap/cache.

Bash

# Em ambientes Linux
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
▶️ Executando a Aplicação
Após configurar seu servidor web, acesse a URL que você definiu (ex: http://seu-projeto.test).

Para um ambiente de desenvolvimento rápido, você também pode usar o servidor embutido do Laravel:

Bash

php artisan serve
A aplicação estará disponível em http://127.0.0.1:8000.

✒️ Autor
[Seu Nome]

LinkedIn: https://www.linkedin.com/in/vitor-araujodev/

GitHub: VitorLucasX

Sinta-se à vontade para customizar as seções, especialmente o link do repositório, seu nome e contatos!
