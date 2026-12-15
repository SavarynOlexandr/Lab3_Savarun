# Peak Store — лабораторна робота 3

Адаптивний каталог гірського спорядження на Vue 3 та Vite. PHP API віддає
каталог у JSON, отримуючи дані з SQLite. Фронтенд підтримує пошук, фільтрацію,
сортування, купівлю й оренду товарів та кошик.

## Вимоги

- Node.js і npm.
- PHP 8.3 або сумісний із розширенням `pdo_sqlite` (є в Laragon).

## Запуск у Laragon

Відкрийте Laragon Terminal і перейдіть у папку проєкту:

```bat
cd /d "E:\Лаб 3 веб"
```

Встановіть залежності та заповніть SQLite початковими товарами:

```bat
npm install
npm run seed
```

Запустіть API в першому терміналі та залиште його працювати:

```bat
npm run api
```

У другому Laragon Terminal перейдіть у ту саму папку та запустіть фронтенд:

```bat
cd /d "E:\Лаб 3 веб"
npm run dev
```

Відкрийте адресу Vite, яку покаже команда `npm run dev` (зазвичай
`http://localhost:5173`). Vite проксіює запити `/api/*` до PHP API на
`http://127.0.0.1:8000`. MySQL та запуск Apache не потрібні.

## API та база даних

- `GET http://127.0.0.1:8000/api/products.php` повертає JSON-масив каталогу.
- Кожен товар має поля `id`, `name`, `price`, `rentalPrice`, `category` та `image`.
- SQLite-база з початковими 9 товарами: `backend/data/catalog.sqlite`.
- Скрипт `npm run seed` створює схему та додає/оновлює початкові записи.

GitHub Pages не запускає PHP. Для роботи каталогу запустіть PHP API локально
через Laragon за інструкціями вище.

## Production-збірка фронтенду

```bat
npm run build
npm run preview
```

Для роботи каталогу під час перегляду також має бути запущений PHP API.
