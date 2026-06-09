# 🚀 Jinsi ya Kupush Kwenye GitHub

## Step 1: Hakikisha Git imeinstall

### **Windows:**
1. Download Git from: https://git-scm.com/download/win
2. Run installer na follow instructions
3. Buka PowerShell/Command Prompt na run:
   ```
   git --version
   ```
   Inapaswa kuonyesha version number

---

## Step 2: Configure Git

Buka PowerShell/Command Prompt na run:

```powershell
git config --global user.name "Jina Lako"
git config --global user.email "email@example.com"
```

Mfano:
```powershell
git config --global user.name "John Doe"
git config --global user.email "john@example.com"
```

---

## Step 3: Initialize Git Repository Locally

```powershell
cd C:\xampp\htdocs\water
git init
git add .
git commit -m "Initial commit - Water Bill Payment System"
```

---

## Step 4: Tengeneza GitHub Repository

1. Jifungue browser na nenda: https://github.com/new
2. Login kwa GitHub account (Tengeneza kama hujana)
3. Ingia:
   - **Repository name**: `watermanagement` (au jina lolote unataka)
   - **Description**: "Online Water Bill Payment System"
   - **Public/Private**: Chagua "Public" (kama unataka kila mtu aone)
4. **USICHAGUE** "Add README.md" (kwa sababu tayari una README)
5. Bofya **"Create repository"**

---

## Step 5: Push Kwenye GitHub

Baada ya kutengeneza repository, GitHub itakuonyesha commands. Run hizi:

```powershell
cd C:\xampp\htdocs\water

git branch -M main

git remote add origin https://github.com/USERNAME/watermanagement.git

git push -u origin main
```

**Badilisha:**
- `USERNAME` = Your GitHub username

Mfano:
```powershell
git remote add origin https://github.com/johndoe/watermanagement.git
git push -u origin main
```

---

## Step 6: Enter GitHub Credentials

GitHub itakuuliza login:
1. Enter GitHub username
2. Enter GitHub password (au Personal Access Token)

---

## ✅ Haraka - Copy/Paste Commands

```powershell
# 1. Go to directory
cd C:\xampp\htdocs\water

# 2. Initialize git
git init

# 3. Add files
git add .

# 4. Create commit
git commit -m "Initial commit - Water Bill Payment System"

# 5. Create remote (replace USERNAME)
git remote add origin https://github.com/USERNAME/watermanagement.git

# 6. Change branch name
git branch -M main

# 7. Push to GitHub
git push -u origin main
```

---

## 🔑 Personal Access Token (Recommended)

Instead of password, use Personal Access Token:

1. Jifungue https://github.com/settings/tokens
2. Bofya "Generate new token"
3. Chagua "repo" scope
4. Generate na copy token
5. Wakati GitHub itakuuliza password, paste token instead

---

## 📝 Baada ya Kupush

1. **Angalia repository**: https://github.com/USERNAME/watermanagement
2. Utaona all files (water_bill_system.php, README.md, water_data.json)
3. README itaonyesha automatically

---

## 🔄 Kwa Updates Baadaye

Ukibadilisha faili locally na unataka kupush tena:

```powershell
cd C:\xampp\htdocs\water
git add .
git commit -m "Description ya changes"
git push
```

---

## 🐛 Common Issues

### **Error: "git is not recognized"**
- Git haijainstall. Download from https://git-scm.com/

### **Error: "fatal: not a git repository"**
- Hakikisha upo kwenye folder na ran `git init`

### **Error: "Authentication failed"**
- Check username/password/token
- Tumia Personal Access Token instead ya password

### **Error: "Cannot push to main"**
- Hakikisha ran `git branch -M main`

---

## 📚 Resources

- Git Tutorial: https://git-scm.com/book/en/v2
- GitHub Docs: https://docs.github.com/
- Create Personal Access Token: https://github.com/settings/tokens

---

**Ready to push? 🚀**
