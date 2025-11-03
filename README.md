# 📝 PHP ToDo App with Login & Register

Bu proje, kullanıcı bazlı **ToDo (Görev Yönetimi)** uygulamasıdır.  
Kullanıcılar sisteme **kayıt olup giriş yapabilir**, ardından **kendilerine özel görevlerini** ekleyebilir, düzenleyebilir veya silebilirler.

---

## 🚀 Özellikler
- Kullanıcı kayıt (Register)
- Kullanıcı girişi (Login)
- Oturum yönetimi (Session)
- Kullanıcıya özel görevler
---

## 🧱 Klasör Yapısı
```
project/
│
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── register.php
│
├── config/
│   └── db.php            
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── navbar.php
│
├── models/
│   ├── todofunctions.php
│   └── userfunctions.php
│
├── public/
    ├── index.php
    └── todoui.php
```

## Veritabanı Yapısı

Bu proje için veritabanını phpMyAdmin üzerinden oluşturabilir ve kendi bağlantı bilgilerinizi db.php dosyasına girerek kullanabilirsiniz.
```sql
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE todos (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

