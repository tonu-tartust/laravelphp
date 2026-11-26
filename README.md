# Blog

A blog built with Laravel 13, Tailwind CSS 4 and DaisyUI. The home page lists posts with a paginated menu.

## 1. Clone the project

You need Git for this step. If `git --version` fails, [install Git](#git) first.

```bash
git clone https://github.com/tonu-tartust/laravelphp.git
cd laravelphp
```

Run all the remaining project commands inside the `laravelphp` folder.

## 2. Install the required programs

| Program                    | Purpose                                                                                        |
| -------------------------- | ---------------------------------------------------------------------------------------------- |
| VS Code                    | Code editor                                                                                    |
| Git                        | Downloading the code                                                                           |
| PHP 8.4.1 or newer         | Running Laravel                                                                                |
| Composer                   | Installing PHP packages                                                                        |
| Bun                        | Installing and building frontend packages (Node.js is not needed)                              |
| Docker with Docker Compose | Running the MariaDB database (not needed if you [use SQLite](#option-b-sqlite-without-docker)) |

### VS Code

Download it from <https://code.visualstudio.com/download>, or use a package manager:

```bash
# Windows
winget install -e --id Microsoft.VisualStudioCode

# macOS (Homebrew)
brew install --cask visual-studio-code

# Ubuntu
sudo snap install code --classic

# Arch Linux (open source build)
sudo pacman -S --needed code
```

### Git

Download it from <https://git-scm.com/downloads>, or use a package manager:

```bash
# Windows
winget install -e --id Git.Git

# macOS (Homebrew)
brew install git

# Ubuntu
sudo apt update && sudo apt install -y git curl unzip

# Arch Linux
sudo pacman -S --needed git curl unzip
```

### PHP and Composer

The easiest way is [php.new](https://php.new), which installs both PHP and Composer with the needed extensions.

macOS:

```bash
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Linux:

```bash
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

Windows (PowerShell, run as administrator):

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Close the terminal and open a new one afterwards.

If you prefer to install them yourself, get PHP from <https://www.php.net/downloads> (or your system's package manager) and Composer from <https://getcomposer.org/download/>.

### Bun

macOS and Linux (Linux needs the `unzip` package):

```bash
curl -fsSL https://bun.com/install | bash
```

Windows (PowerShell):

```powershell
powershell -c "irm bun.sh/install.ps1|iex"
```

### Docker

- **Windows and macOS:** install [Docker Desktop](https://www.docker.com/products/docker-desktop/) and start it.
- **Ubuntu:**

    ```bash
    sudo apt install -y docker.io docker-compose-v2
    ```

- **Arch Linux:**

    ```bash
    sudo pacman -S --needed docker docker-compose
    ```

On Linux, also start Docker and allow your user to run it. Log out and back in after these commands.

```bash
sudo systemctl enable --now docker
sudo usermod -aG docker $USER
```

### Check the installation

Open a new terminal. Each command should print a version number, and PHP must be 8.4.1 or newer. Skip the last command if you use SQLite.

```bash
git --version
php --version
composer --version
bun --version
docker compose version
```

## 3. Enable the PHP extensions

The project needs these extensions:

`ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `iconv`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_mysql`, `pdo_sqlite`, `session`, `simplexml`, `sqlite3`, `tokenizer`, `xml`, `xmlwriter`, `zip`

`pdo_mysql` is for the MariaDB database. `pdo_sqlite` and `sqlite3` are for the tests and the SQLite option.

**If you installed PHP with php.new, you can skip to the check at the end of this section.**

Otherwise, find your `php.ini` file:

```bash
php --ini
```

If no file is loaded on Windows, copy `php.ini-development` in the PHP folder and name the copy `php.ini`.

Open `php.ini` in an editor. To enable an extension, remove the `;` at the start of its line.

**Windows:** enable these lines:

```ini
extension_dir = "ext"

extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

**Arch Linux:** install the SQLite package first:

```bash
sudo pacman -S --needed php php-sqlite composer
```

Then enable these lines in `/etc/php/php.ini`:

```ini
extension=curl
extension=iconv
extension=pdo_mysql
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

**Ubuntu:** extensions are separate packages, which are enabled when installed. Your Ubuntu release must provide PHP 8.4.1 or newer; if it does not, use php.new.

```bash
sudo apt install -y php-cli php-curl php-mbstring php-xml php-zip php-mysql php-sqlite3
```

**Check:** list the enabled extensions.

```bash
php -m
```

## 4. Install the dependencies

```bash
composer install
bun install
```

Use Bun, not npm: `bun.lock` is the up-to-date lock file for this project.

## 5. Create the .env file

The `.env` file holds your local settings. Create it from the example and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

## 6. Create the database

Choose **one** of the two options.

### Option A: MariaDB with Docker (default)

The settings in `.env.example` already match `docker-compose.yml`, so nothing needs to be changed. Start the database:

```bash
docker compose up -d
```

The first start downloads MariaDB and takes a moment to initialise. Wait about 30 seconds, then create the tables and add 1000 example posts:

```bash
php artisan migrate
php artisan db:seed
```

If you get `MySQL server has gone away` or `Connection refused`, the database is not ready yet. Wait a little and run the command again.

### Option B: SQLite (without Docker)

Open `.env` and change the six `DB_` lines to match this. Set `DB_CONNECTION` to `sqlite` and comment out the other five with `#`, otherwise the migration fails.

```ini
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=33062
# DB_DATABASE=blog
# DB_USERNAME=root
# DB_PASSWORD=example
```

Create the database file, then create the tables and add 1000 example posts:

```bash
php -r "touch('database/database.sqlite');"
php artisan migrate
php artisan db:seed
```

Run `php artisan db:seed` only once. Each run adds another 1000 posts.

## 7. Run the project

```bash
composer run dev
```

This starts the web server, the queue worker, the log viewer (not on Windows) and Vite. Keep the terminal open while you work.

Open the site at **<http://localhost:8000>**.

If port 8000 is already in use, the server picks the next free port. Use the address in the `Server running on [...]` line of the terminal output.

You should see the post cards and the page menu on the home page. Press `Ctrl+C` to stop the project.

### Running it again later

Start Docker (Option A only), then run:

```bash
docker compose up -d
composer run dev
```

After pulling new changes, update the dependencies and the database:

```bash
git pull
composer install
bun install
php artisan migrate
```
