# FinTrack — жеке қаржыны басқару жүйесі

## Жоба туралы

Бұл веб-қосымша пайдаланушыға табысы мен шығысын есепке алуға, қарыздарын бақылауға, банк карталарын жүргізуге, жинақ жасауға және ақшасы қайда кеткенін көруге мүмкіндік береді. Жоба PHP және MySQL көмегімен әзірленген.

## Негізгі мүмкіндіктер

- Пайдаланушыларды тіркеу, жүйеге кіру және 4 таңбалы PIN-код
- Табыс пен шығыс жазбаларын қосу, қарау, өңдеу және жою (CRUD)
- Жазбаларды атауы бойынша іздеу
- Санат пен ай бойынша сүзу, күні бойынша сұрыптау, пагинация
- Қарыздарды есепке алу және «Төленді» деп белгілеу
- Банк карталарын сақтау (тек соңғы 4 цифр)
- Жалақыдан жинаққа автоматты аударым
- Санаттар бойынша айлық шығыс қорытындысы мен диаграммасы
- Қауіпсіздік және валидация (CSRF, prepared statements, XSS-қорғау)

## Дерекқор құрылымы

- *users*: пайдаланушылар (id, name, email, password_hash, pin_hash, auto_save, save_pct, created_at)
- *categories*: санаттар (id, name, icon, type, is_salary)
- *transactions*: қаржылық жазбалар (id, user_id, category_id, title, amount, tx_date, created_at)
- *debts*: қарыздар (id, user_id, person, amount, kind, paid, created_at)
- *cards*: банк карталары (id, user_id, bank, last4, holder)

## Негізгі беттер тізімі

1. register.php / login.php / pin.php — Тіркелу, кіру, PIN-код
2. index.php — Журнал: айлық қалдық, жазбалар, іздеу, сүзу
3. transaction_form.php — Жазбаны қосу және өңдеу
4. summary.php — Санаттар бойынша айлық қорытынды
5. debts.php — Қарыздар
6. cards.php — Банк карталары
7. savings.php — Жинақ және автожинақ

## Технологиялар

- *Frontend:* HTML5, CSS3
- *Backend:* PHP
- *Database:* MySQL

FinTrack дерекқоры MySQL жүйесінде жасалған және 5 кестеден тұрады: users, categories, transactions, debts және cards. Кестелер арасында сыртқы кілттер (Foreign Key) арқылы байланыс орнатылған.
https://fintrack2026.lovestoblog.com/index.php
![ER-диаграмма](1.jpg)
