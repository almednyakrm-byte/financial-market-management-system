# نظام إدارة البورصات والمنظمات المالية
==========================

### Overview & Project Purpose

نظام إدارة البورصات والمنظمات المالية هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة البورصات والمنظمات المالية من خلال تتبع الأسهم وإدارة الحسابات والرسائل المالية. يهدف هذا المشروع إلى توفير حل شامل وموثوق للنظم المالية.

### Project Structure Mapping


.
├── docker-compose.yml
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── account.py
│   │   ├── stock.py
│   │   └── message.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── account_routes.py
│   │   ├── stock_routes.py
│   │   └── message_routes.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── account_service.py
│   │   ├── stock_service.py
│   │   └── message_service.py
│   ├── utils
│   │   ├── __init__.py
│   │   └── database.py
│   └── main.py
├── config
│   ├── __init__.py
│   └── database.py
├── requirements.txt
└── tests
    ├── __init__.py
    ├── test_account.py
    ├── test_stock.py
    └── test_message.py


### Step-by-Step Instructions on Running the Environment using Docker-Compose up

1. **Install Docker and Docker-Compose**: تأكد من أنك تمتلك Docker و Docker-Compose مثبتين على جهازك.
2. **تثبيت dependencies**: استخدم الأمر التالي لتنزيل dependencies المطلوبة:
   bash
pip install -r requirements.txt

3. **تشغيل environment باستخدام Docker-Compose**: استخدم الأمر التالي لتشغيل environment باستخدام Docker-Compose:
   bash
docker-compose up

4. **تأكد من تشغيل containers**: تأكد من أن containers تم تشغيلها بنجاح. يمكنك استخدام الأمر التالي لتحديد حالة containers:
   bash
docker-compose ps

5. **تأكد من الاتصال بالبيانات**: تأكد من أنك تمت إضافة بيانات إلى قاعدة البيانات. يمكنك استخدام الأمر التالي لتحديد حالة قاعدة البيانات:
   bash
docker-compose exec app python app/utils/database.py status


### Listing of Modules, Tables, and Roles

#### Modules

*   `account`: يحتوي على وظائف لإدارة الحسابات.
*   `stock`: يحتوي على وظائف لتتبع الأسهم.
*   `message`: يحتوي على وظائف لإرسال الرسائل المالية.

#### Tables

*   `accounts`: يحتوي على بيانات الحسابات.
*   `stocks`: يحتوي على بيانات الأسهم.
*   `messages`: يحتوي على بيانات الرسائل المالية.

#### Roles

*   `admin`: يحتوي على صلاحيات إدارية.
*   `user`: يحتوي على صلاحيات المستخدم.

### Contact Developer Details

*   **اسم المطور**: [اسمك]
*   **البريد الإلكتروني**: [بريدك الإلكتروني]
*   **رابط Git**: [رابط Git]
*   **رابط GitHub**: [رابط GitHub]

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
