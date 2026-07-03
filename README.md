# نظام إدارة المشاريعات (إضافة، تعديل، حذف، جدول)
==========================

### Overview & Project Purpose

نظام إدارة المشاريعات هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة المشاريعات من خلال إضافة، تعديل، حذف، و عرض البيانات في جدول. يتيح هذا النظام للمستخدمين إدارة المشاريعات بشكل فعال وسهل.

### Project Structure Mapping


.
├── docker-compose.yml
├── .env
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── project.py
│   │   └── table.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── project.py
│   │   └── table.py
│   ├── templates
│   │   ├── base.html
│   │   ├── project.html
│   │   └── table.html
│   ├── static
│   │   ├── css
│   │   │   └── style.css
│   │   └── js
│   │       └── script.js
│   └── __init__.py
├── requirements.txt
└── venv


### Step-by-Step Instructions on Running the Environment using Docker-compose up

1. **Install Docker and Docker Compose**: قم بتثبيت Docker و Docker Compose على جهازك.
2. ** Clone Repository**: Clone هذا المشروع إلى جهازك باستخدام Git.
3. **Create .env File**: قم بإنشاء ملف `.env` في مجلد المشروع واضبط المتغيرات التالية:
makefile
DB_HOST=localhost
DB_USER=your_username
DB_PASSWORD=your_password
DB_NAME=your_database

4. **Build and Run Containers**: قم بتشغيل الأمر التالي في مجلد المشروع:
bash
docker-compose up --build

5. **Access Application**: قم بزيارة `http://localhost:5000` في متصفحك لوصول إلى التطبيق.

### Listing of Modules, Tables, and Roles

#### Modules

*   **Project**: يتيح هذا الموديل إدارة المشاريعات من خلال إضافة، تعديل، حذف، و عرض البيانات.
*   **Table**: يتيح هذا الموديل إدارة الجداول من خلال إضافة، تعديل، حذف، و عرض البيانات.

#### Tables

*   **projects**: يحتوي هذا الجدول على بيانات المشاريعات.
*   **tables**: يحتوي هذا الجدول على بيانات الجداول.

#### Roles

*   **admin**: يتيح هذا الدور إدارة المشاريعات و الجداول.
*   **user**: يتيح هذا الدور إدارة المشاريعات و الجداول بشكل محدود.

### Contact Developer Details

*   **Developer Name**: [Your Name]
*   **Email**: [your_email@example.com](mailto:your_email@example.com)
*   **GitHub**: [your_github_username](https://github.com/your_github_username)

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
