# Deployment Guide - Render + Supabase

## Step 1: Prepare Your Local Environment

### 1.1 Update your .env file for production
Open your `.env` file and keep a backup. You'll need to update these values later with Supabase credentials.

### 1.2 Run production optimizations
```bash
composer install --optimize-autoloader --no-dev
npm install
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Step 2: Set Up Supabase Database

### 2.1 Create a Supabase Project
1. Go to https://supabase.com
2. Sign up or log in
3. Click "New Project"
4. Fill in:
   - **Name**: `magma-admin`
   - **Database Password**: Generate a strong password (SAVE THIS!)
   - **Region**: Singapore (recommended for Malaysia)
5. Click "Create new project" and wait 1-2 minutes

### 2.2 Get Supabase Connection Details
1. Go to **Settings** → **Database**
2. Copy the **Connection string** in URI format:
   ```
   postgresql://postgres:[YOUR-PASSWORD]@db.xxx.supabase.co:5432/postgres
   ```
3. Note these values:
   - **Host**: `db.xxx.supabase.co`
   - **Database**: `postgres`
   - **Port**: `5432`
   - **Username**: `postgres`
   - **Password**: Your Supabase password

### 2.3 Run Migrations on Supabase
**Option A: Use Supabase SQL Editor (Recommended)**
1. Go to **SQL Editor** in Supabase
2. Run these commands to create tables:

```sql
-- Create users table (Laravel default)
CREATE TABLE users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    role VARCHAR(50) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create student_registrations table
CREATE TABLE student_registrations (
    id BIGSERIAL PRIMARY KEY,
    nama_pelatih VARCHAR(255),
    no_telefon_pelatih VARCHAR(20),
    no_telefon_bapa VARCHAR(20),
    no_telefon_ibu VARCHAR(20),
    nama_pusat_bertauliah VARCHAR(255),
    program_pilihan VARCHAR(255),
    tarikh_pendaftaran DATE,
    alamat_surat_menyurat TEXT,
    negeri VARCHAR(100),
    jumlah_yuran_pendaftaran DECIMAL(10,2) DEFAULT 1900.00,
    jumlah_pra_pendaftaran DECIMAL(10,2) DEFAULT 0,
    nama_pa VARCHAR(255),
    nama_pengurus VARCHAR(255),
    status VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create registration_options table
CREATE TABLE registration_options (
    id BIGSERIAL PRIMARY KEY,
    type VARCHAR(50) NOT NULL,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create password_resets table
CREATE TABLE password_resets (
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create failed_jobs table
CREATE TABLE failed_jobs (
    id BIGSERIAL PRIMARY KEY,
    uuid VARCHAR(255) UNIQUE NOT NULL,
    connection TEXT NOT NULL,
    queue TEXT NOT NULL,
    payload TEXT NOT NULL,
    exception TEXT NOT NULL,
    failed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create migrations table
CREATE TABLE migrations (
    id INT SERIAL PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INT NOT NULL
);
```

**Option B: Connect Laravel locally to Supabase first**
Update your local `.env` temporarily:
```env
DB_CONNECTION=pgsql
DB_HOST=db.xxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your_supabase_password
```

Then run:
```bash
php artisan migrate
php artisan db:seed
```

## Step 3: Update render.yaml with Supabase Credentials

Open `render.yaml` and update these values:
- `DB_HOST`: Your Supabase host (e.g., `db.xxx.supabase.co`)
- `DB_PASSWORD`: Leave as `sync: false` (you'll set this in Render)

## Step 4: Push to GitHub

### 4.1 Add all files to Git
```bash
git add .
```

### 4.2 Commit changes
```bash
git commit -m "Initial commit - Laravel admin dashboard ready for deployment"
```

### 4.3 Add remote repository
```bash
git remote add origin https://github.com/daphnejane015-alt/MAGMA_Dashboard.git
```

### 4.4 Push to GitHub
```bash
git branch -M main
git push -u origin main
```

**Note**: If GitHub asks for authentication, you'll need to:
1. Create a Personal Access Token in GitHub settings
2. Use the token as your password

## Step 5: Deploy to Render

### 5.1 Create a Render Account
1. Go to https://render.com
2. Sign up (free tier available)
3. Connect your GitHub account

### 5.2 Create a New Web Service
1. Click **New** → **Web Service**
2. Select `MAGMA_Dashboard` repository
3. Configure:
   - **Name**: `magma-admin`
   - **Region**: Singapore (same as Supabase)
   - **Branch**: `main`
   - **Runtime**: `PHP`
   - **Build Command**:
     ```
     composer install --optimize-autoloader --no-dev && npm install && npm run build
     ```
   - **Start Command**:
     ```
     php artisan serve --host=0.0.0.0 --port=$PORT
     ```
   - **Instance Type**: Free

### 5.3 Add Environment Variables in Render
In the Render dashboard for your service, add these:

| Key | Value |
|-----|-------|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Generate locally: `php artisan key:generate` and paste the value |
| `APP_URL` | Your Render URL (e.g., `https://magma-admin.onrender.com`) |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | Your Supabase host (e.g., `db.xxx.supabase.co`) |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres` |
| `DB_PASSWORD` | Your Supabase password |
| `CACHE_DRIVER` | `file` |
| `SESSION_DRIVER` | `file` |
| `QUEUE_CONNECTION` | `sync` |

### 5.4 Deploy
Click **Create Web Service**. Render will build and deploy your app.

## Step 6: Post-Deployment

### 6.1 Generate APP_KEY
If you haven't already, run locally:
```bash
php artisan key:generate
```
Copy the `APP_KEY` value from your `.env` and add it to Render environment variables.

### 6.2 Test Your Deployment
1. Visit your Render URL (e.g., `https://magma-admin.onrender.com`)
2. Test login functionality
3. Verify database connections
4. Check all features work

### 6.3 Configure Supabase Security
1. Go to Supabase **Authentication** → **Settings**
2. Add your Render URL to allowed origins
3. Go to **Database** → **Settings** → **Connection Pooling**
4. Enable connection pooling for better performance

## Important Notes

### Free Tier Limitations
- **Render Free**: 750 hours/month, sleeps after 15 min inactivity
- **Supabase Free**: 500MB database, 1GB bandwidth/month

### For Production Use
Consider upgrading to:
- **Render Standard**: $7/month for no sleep times
- **Supabase Pro**: $25/month for 8GB database

### Backup Strategy
- Supabase provides automatic daily backups (7 days retention on free tier)
- Export data regularly via Supabase dashboard

### Troubleshooting
If deployment fails:
1. Check Render logs for errors
2. Verify all environment variables are set
3. Ensure Supabase connection details are correct
4. Check that your migrations ran successfully on Supabase
