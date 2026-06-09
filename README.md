# 💧 Mfumo wa Malipo ya Bili za Maji Online

## Maelezo ya Mfumo

Mfumo huu ni programu ya kumaindia malipo ya bili za maji kupitia internet (online). Inaruhusu watumiaji wa maji kulogin, kuangalia bili zao za kila mwezi, na kulipa mali kwa njia rahisi na salama.

Mfumo huu umatengenezwa kwa ajili ya **Meneja wa Maji** na **Watumiaji wa Maji** ili kusimplify process ya malipo na kupenya record ya nani amelipia nini.

---

## 🎯 Madhumuni ya Mfumo

- ✅ Kuruhusu watumiaji kulogin kwa username na password
- ✅ Kuruhusu watumiaji kujisajili (register) kwa mwenyewe
- ✅ Kuonyesha bili za kila mwezi
- ✅ Kuangalia deni (outstanding bills)
- ✅ Kulipa bili online
- ✅ Kuangalia history ya malipo
- ✅ Kusimplify kazi ya meneja wa maji

---

## 🚀 Vipengele vya Mfumo

### 1. **Sistema ya Login/Register**
- Watumiaji wapya wanaweza kujisajili (register)
- Watumiaji wanaozijua inaweza kulogin
- Password encryption kwa security
- Username lazima iwe pekee

### 2. **User Profile Information**
Kila user ana information yifuatayo:
- **Jina Lake Halisi** (Full Name)
- **Namba ya Nyumba** (House Number) - Kwa Meneja kufahamu nyumba gani
- **Sehem Anayokaa** (Location) - Kwa Meneja kufahamu sehemu
- **Account Number** - Automatic generated
- **Email** (Optional)

### 3. **Dashboard**
Ukumbuke login, user huona:
- Account information card (Account Number, Full Name, House Number, Location)
- Quick Stats (Total Debt na Total Paid)
- Outstanding Bills section
- Payment History section
- Logout button

### 4. **Outstanding Bills Section (DENI)**
- Inaonyesha bili zote hazijalipwa
- Inaonyesha jumla ya DENI kwa rangi nyekundu
- Inaonyesha siku ngapi bill imeuchelewezelea
- Button "Pay Now" kwa kulipa kila bill

Mfano:
```
TOTAL OUTSTANDING AMOUNT
TZS 17,500
3 unpaid bill(s)
```

### 5. **Payment History Section**
- Inaonyesha bili zote zilizolipwa
- Inaonyesha tarehe ya kulipia (Date Paid)
- Inaonyesha total ya malipo
- Status badge kuonyesha "Paid ✓"

### 6. **Payment Processing**
- Modal window kuconfirm payment
- Inaonyesha user information:
  - Jina la user
  - Account Number
  - House Number
  - Location
- Inaonyesha bill details:
  - Month (Mwezi)
  - Amount (Sura)
- Button "Confirm & Pay" kulipa bill

### 7. **Data Storage**
- Data imestorage kwenye JSON file (water_data.json)
- Hapana need ya database (MySQL)
- Laini ya programu, data imestore

---

## 📋 Jinsi ya Kutumia Mfumo

### **Step 1: Jisajili (Register)**
1. Buka `http://localhost/water/water_bill_system.php`
2. Bofya tab ya **"Register"**
3. Ingia:
   - **Username** (pekee)
   - **Password** (min 4 characters)
   - **Confirm Password** (iwe sawa na password)
   - **Full Name** (Jina lako halisi)
   - **House Number** (Namba ya nyumba, mfano: 123, A-45)
   - **Location** (Sehemu, mfano: Dar es Salaam, Morogoro)
4. Bofya **"Register Account"**
5. Utapokea message: "Registration successful! Please login with your credentials."

### **Step 2: Logia (Login)**
1. Bofya tab ya **"Login"**
2. Ingia username na password yako
3. Bofya **"Login"**
4. Utaingiza kwenye Dashboard

### **Step 3: Angalia Dashboard**
Baada ya login, utaona:
- Account information yako (Jina, House Number, Location, Account Number)
- **TOTAL DEBT** - Jumla ya deni lako kwa rangi nyekundu
- **TOTAL PAID** - Jumla ya malipo yaliyofanywa kwa rangi kijani

### **Step 4: Angalia Deni (Outstanding Bills)**
1. Scroll chini kuona "Outstanding Bills (Deni)" section
2. Utaona:
   - Bill info (Month, Year, Amount)
   - Days Overdue (Siku zilizopita bila kulipa)
   - **"Pay Now"** button

Mfano:
```
January        2024    5,000 TZS    45 days     [Pay Now]
February       2024    5,500 TZS    30 days     [Pay Now]
March          2024    6,000 TZS    15 days     [Pay Now]
```

### **Step 5: Lipa Bill**
1. Bofya **"Pay Now"** button kwa bill unataka kulipa
2. Modal window itafunguka inaonyesha:
   - Jina lako
   - Account Number
   - House Number
   - Location
   - Bill details (Month na Amount)
3. Bofya **"Confirm & Pay"** kulipa
4. Utapokea message: "✓ Bill paid successfully!"
5. Bill status itabadilika kutoka "Pending" → "Paid"

### **Step 6: Angalia Payment History**
1. Scroll chini kuona "Payment History (Malipo Yaliyofanywa)" section
2. Utaona bili zote zilizolipwa na tarehe za kulipia
3. Utaona **TOTAL PAID** - Jumla ya pesa zote zilizolipwa

---

## 👨‍💼 Kwa Meneja wa Maji

### **Faida za Mfumo Huu:**

1. **Kufahamu Nani Amelipia**
   - Jina la user → Nyumba gani → Sehem gani
   - Tarehe ya kulipia (Date Paid)

2. **Kufahamu Nani Ana Deni**
   - User yeyote yenye outstanding bills
   - Sura ya deni
   - Siku ngapi deni imeuchelewezelea

3. **Ku-track Malipo**
   - History ya malipo kwa kila user
   - Total paid per user
   - Total debt per user

4. **Kuangalia Data**
   - Data yote imastorage kwenye `water_data.json`
   - Unaweza kuexport data kwa manager

---

## 📁 Struktura ya Faili

```
water/
├── water_bill_system.php    (Main file - PHP backend + HTML + CSS + JavaScript)
├── water_data.json          (Data file - Auto-created)
└── README.md                (This file)
```

---

## 🔒 Security Features

- ✅ **Password Encryption** - Passwords zimecrypted kwa BCRYPT
- ✅ **Session Management** - Session handling kwa security
- ✅ **Input Validation** - All inputs validated
- ✅ **Data Sanitization** - htmlspecialchars kwa security

---

## 🛠️ Technical Stack

- **Backend**: PHP 7.0+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Data Storage**: JSON (File-based)
- **Server**: Apache (XAMPP/WAMP/LAMP)

---

## 📝 Demo Credentials

Kwenye faili, wanaweza kumfanya demo users, lakini kwa sasa:
- **Sistema inatangia watumiaji kujisajili kwenyewe**
- Kila user ana data yake tofauti

---

## ⚙️ Installation Instructions

### **Hatua 1: Copy Faili**
1. Copy `water_bill_system.php` kwenye `htdocs` folder ya XAMPP
   ```
   C:\xampp\htdocs\water\water_bill_system.php
   ```

### **Hatua 2: Start XAMPP**
1. Buka XAMPP Control Panel
2. Start Apache
3. Bofya "Admin" kwenye Apache (ama buka browser)

### **Hatua 3: Jifungue Browser**
```
http://localhost/water/water_bill_system.php
```

### **Hatua 4: Register na Login**
1. Register kwa kuingia username, password, jina, house number, location
2. Login kwa username na password
3. Jaribu kulipa bill

---

## 🐛 Troubleshooting

### **Problem: "water_data.json not found"**
- Solution: Faili itacreate automatically wakati wa kwanza ukarun mfumo

### **Problem: "Cannot write to water_data.json"**
- Solution: Hakikisha folder `water/` ina write permissions

### **Problem: Session not working**
- Solution: Hakikisha PHP sessions zimeconfigure kwa server

### **Problem: Password sielewi sare**
- Solution: Password encrypted kwa BCRYPT, sio ASCII

---

## 📊 Data Format (water_data.json)

```json
{
  "users": {
    "username1": {
      "password": "$2y$10$...",
      "full_name": "John Doe",
      "house_number": "123",
      "location": "Dar es Salaam",
      "account_no": "ABC123",
      "registration_date": "2024-01-15",
      "bills": [
        {
          "month": "January",
          "year": 2024,
          "amount": 5000,
          "status": "pending",
          "date_paid": null
        },
        {
          "month": "February",
          "year": 2024,
          "amount": 5500,
          "status": "paid",
          "date_paid": "2024-02-10"
        }
      ]
    }
  }
}
```

---

## 📞 Support

Kwa maswali au issues, kontakta Meneja wa Maji au IT Support.

---

## 📝 Version

**Version**: 1.0  
**Last Updated**: June 2024  
**Language**: Swahili (Kiswahili)

---

## ✨ Future Features (Inayoweza Kuongezwa)

- [ ] SMS notifications when bill is due
- [ ] Email notifications
- [ ] Mobile app
- [ ] Admin panel kwa manager
- [ ] Payment gateway integration (Stripe, PayPal, etc.)
- [ ] Bulk user import
- [ ] Report generation
- [ ] Analytics dashboard

---

**Made with ❤️ for Water Management System**
