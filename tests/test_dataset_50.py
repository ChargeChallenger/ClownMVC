#!/usr/bin/env python3
"""
Тест-кейс ТК-7: Тестирование на значительной выборке входных данных (55 наборов).

Методы отбора тестовых наборов (согласно методическим указаниям):
  1. Классы эквивалентности (валидные / невалидные названия, тарифы, ID, фильтры);
  2. Анализ граничных значений (длина 1/2/200/201; тариф -0.01/0/1/1000000/1000001);
  3. Оценка рисков (SQL-инъекции, XSS-теги, нечисловые строки, инвертированные интервалы).
"""

import json
import os
import re
import sys
import urllib.parse

from test_automated_suite import HttpClient

# 35 наборов для валидации формы добавления костюма (/admin/catalog/add)
# Формат: (id, method, description, payload, expected_valid)
COSTUME_ADD_DATASETS = [
    # --- Граничные значения длины названия ---
    ("DS-01", "Граничные значения", "Пустое название (0 символов)", {"name": "", "tariff": "1000", "categoryid": "1", "themeid": "1"}, False),
    ("DS-02", "Граничные значения", "Название из пробелов", {"name": "   ", "tariff": "1000", "categoryid": "1", "themeid": "1"}, False),
    ("DS-03", "Граничные значения", "Название длиной 1 символ (ниже мин.)", {"name": "А", "tariff": "1000", "categoryid": "1", "themeid": "1"}, False),
    ("DS-04", "Граничные значения", "Название длиной 2 символа (мин. граница)", {"name": "Эл", "tariff": "1000", "categoryid": "1", "themeid": "1"}, True),
    ("DS-05", "Граничные значения", "Название длиной 3 символа (мин.+1)", {"name": "Эль", "tariff": "1000", "categoryid": "1", "themeid": "1"}, True),
    ("DS-06", "Граничные значения", "Название длиной 199 символов (макс.-1)", {"name": "К" * 199, "tariff": "1000", "categoryid": "1", "themeid": "1"}, True),
    ("DS-07", "Граничные значения", "Название длиной 200 символов (макс. граница)", {"name": "К" * 200, "tariff": "1000", "categoryid": "1", "themeid": "1"}, True),
    ("DS-08", "Граничные значения", "Название длиной 201 символ (выше макс.)", {"name": "К" * 201, "tariff": "1000", "categoryid": "1", "themeid": "1"}, False),
    ("DS-09", "Классы эквивалентности", "Название длиной 500 символов", {"name": "Д" * 500, "tariff": "1000", "categoryid": "1", "themeid": "1"}, False),

    # --- Граничные значения и классы эквивалентности тарифа ---
    ("DS-10", "Классы эквивалентности", "Пустой тариф", {"name": "Тест-10", "tariff": "", "categoryid": "1", "themeid": "1"}, False),
    ("DS-11", "Классы эквивалентности", "Отрицательный тариф (-500)", {"name": "Тест-11", "tariff": "-500", "categoryid": "1", "themeid": "1"}, False),
    ("DS-12", "Граничные значения", "Отрицательный тариф (-0.01)", {"name": "Тест-12", "tariff": "-0.01", "categoryid": "1", "themeid": "1"}, False),
    ("DS-13", "Граничные значения", "Нулевой тариф (0)", {"name": "Тест-13", "tariff": "0", "categoryid": "1", "themeid": "1"}, False),
    ("DS-14", "Граничные значения", "Минимальный положительный тариф (0.01)", {"name": "Тест-14", "tariff": "0.01", "categoryid": "1", "themeid": "1"}, True),
    ("DS-15", "Граничные значения", "Тариф = 1 ₽", {"name": "Тест-15", "tariff": "1", "categoryid": "1", "themeid": "1"}, True),
    ("DS-16", "Классы эквивалентности", "Типовой тариф (1250)", {"name": "Тест-16", "tariff": "1250", "categoryid": "1", "themeid": "1"}, True),
    ("DS-17", "Классы эквивалентности", "Дробный тариф через точку (1499.99)", {"name": "Тест-17", "tariff": "1499.99", "categoryid": "1", "themeid": "1"}, True),
    ("DS-18", "Классы эквивалентности", "Дробный тариф через запятую (1499,50)", {"name": "Тест-18", "tariff": "1499,50", "categoryid": "1", "themeid": "1"}, True),
    ("DS-19", "Граничные значения", "Тариф = 999999.99 (макс.-0.01)", {"name": "Тест-19", "tariff": "999999.99", "categoryid": "1", "themeid": "1"}, True),
    ("DS-20", "Граничные значения", "Тариф = 1000000 (макс. граница)", {"name": "Тест-20", "tariff": "1000000", "categoryid": "1", "themeid": "1"}, True),
    ("DS-21", "Граничные значения", "Тариф = 1000000.01 (выше макс.)", {"name": "Тест-21", "tariff": "1000000.01", "categoryid": "1", "themeid": "1"}, False),
    ("DS-22", "Классы эквивалентности", "Тариф = 99999999", {"name": "Тест-22", "tariff": "99999999", "categoryid": "1", "themeid": "1"}, False),
    ("DS-23", "Классы эквивалентности", "Текстовый тариф (abc)", {"name": "Тест-23", "tariff": "abc", "categoryid": "1", "themeid": "1"}, False),
    ("DS-24", "Классы эквивалентности", "Тариф со спецсимволами (1000₽)", {"name": "Тест-24", "tariff": "1000₽", "categoryid": "1", "themeid": "1"}, False),
    ("DS-25", "Оценка рисков", "SQL-инъекция в поле тарифа", {"name": "Тест-25", "tariff": "100; DROP TABLE user;--", "categoryid": "1", "themeid": "1"}, False),

    # --- Проверка внешних ключей (категория / тематика) ---
    ("DS-26", "Граничные значения", "Категория ID = 0", {"name": "Тест-26", "tariff": "1000", "categoryid": "0", "themeid": "1"}, False),
    ("DS-27", "Классы эквивалентности", "Категория ID отрицательный (-1)", {"name": "Тест-27", "tariff": "1000", "categoryid": "-1", "themeid": "1"}, False),
    ("DS-28", "Граничные значения", "Тематика ID = 0", {"name": "Тест-28", "tariff": "1000", "categoryid": "1", "themeid": "0"}, False),
    ("DS-29", "Классы эквивалентности", "Тематика ID отрицательный (-5)", {"name": "Тест-29", "tariff": "1000", "categoryid": "1", "themeid": "-5"}, False),
    ("DS-30", "Классы эквивалентности", "Оба ID не заданы (0, 0)", {"name": "Тест-30", "tariff": "1000", "categoryid": "0", "themeid": "0"}, False),

    # --- Оценка рисков: спецсимволы, XSS, SQL-инъекции в названии ---
    ("DS-31", "Оценка рисков", "Только HTML-теги в названии (после strip_tags пусто)", {"name": "<script></script>", "tariff": "1000", "categoryid": "1", "themeid": "1"}, False),
    ("DS-32", "Оценка рисков", "Название с кавычками и апострофом", {"name": "Костюм 'Рыцарь' \"Айвенго\"", "tariff": "1800", "categoryid": "1", "themeid": "5"}, True),
    ("DS-33", "Оценка рисков", "SQL-строка в названии (экранируется безопасно)", {"name": "Тест ' OR 1=1 --", "tariff": "1100", "categoryid": "2", "themeid": "3"}, True),
    ("DS-34", "Классы эквивалентности", "Валидный детский костюм, статус выключен", {"name": "Тест-34 Зайчик", "tariff": "650", "categoryid": "2", "themeid": "3"}, True),
    ("DS-35", "Классы эквивалентности", "Валидный парный костюм, высокий тариф", {"name": "Тест-35 Принц и Принцесса", "tariff": "3500", "categoryid": "4", "themeid": "3"}, True),
]

# 20 наборов для параметризованного отчёта (/admin/report) и фильтров каталога (/catalog)
# Формат: (id, method, description, url_path)
QUERY_FILTER_DATASETS = [
    ("DS-36", "Классы эквивалентности", "Отчёт: стандартный диапазон 0..5000, все тематики", "/admin/report?min_tariff=0&max_tariff=5000&themeid=0"),
    ("DS-37", "Граничные значения", "Отчёт: нулевой диапазон 0..0", "/admin/report?min_tariff=0&max_tariff=0&themeid=0"),
    ("DS-38", "Граничные значения", "Отчёт: точное совпадение тарифа 1500..1500", "/admin/report?min_tariff=1500&max_tariff=1500&themeid=0"),
    ("DS-39", "Граничные значения", "Отчёт: инвертированный диапазон min > max (3000..500)", "/admin/report?min_tariff=3000&max_tariff=500&themeid=0"),
    ("DS-40", "Классы эквивалентности", "Отчёт: отрицательный min_tariff (-1000..2000)", "/admin/report?min_tariff=-1000&max_tariff=2000&themeid=0"),
    ("DS-41", "Классы эквивалентности", "Отчёт: тематика 1 (Новый год)", "/admin/report?min_tariff=0&max_tariff=5000&themeid=1"),
    ("DS-42", "Классы эквивалентности", "Отчёт: тематика 2 (Хэллоуин)", "/admin/report?min_tariff=0&max_tariff=5000&themeid=2"),
    ("DS-43", "Граничные значения", "Отчёт: несуществующая тематика (themeid=9999)", "/admin/report?min_tariff=0&max_tariff=5000&themeid=9999"),
    ("DS-44", "Оценка рисков", "Отчёт: нечисловые параметры min/max", "/admin/report?min_tariff=abc&max_tariff=xyz&themeid=drop"),
    ("DS-45", "Оценка рисков", "Отчёт: SQL-инъекция в themeid", "/admin/report?min_tariff=0&max_tariff=5000&themeid=1%20OR%201=1"),
    ("DS-46", "Классы эквивалентности", "Каталог: без фильтров", "/catalog"),
    ("DS-47", "Классы эквивалентности", "Каталог: фильтр по категории 1", "/catalog?category=1"),
    ("DS-48", "Классы эквивалентности", "Каталог: фильтр по тематике 4", "/catalog?theme=4"),
    ("DS-49", "Классы эквивалентности", "Каталог: комбинированный фильтр категория+тематика+тариф", "/catalog?category=1&theme=1&tariffmin=1000&tariffmax=2000"),
    ("DS-50", "Граничные значения", "Каталог: несуществующая категория 999", "/catalog?category=999"),
    ("DS-51", "Оценка рисков", "Каталог: SQL-инъекция в category", "/catalog?category=1%27%20UNION%20SELECT%201--"),
    ("DS-52", "Оценка рисков", "Каталог: нечисловой tariffmin/tariffmax", "/catalog?tariffmin=hello&tariffmax=world"),
    ("DS-53", "Классы эквивалентности", "Поиск админ-каталога: кириллица (Мороз)", "/admin/catalog?q=%D0%9C%D0%BE%D1%80%D0%BE%D0%B7"),
    ("DS-54", "Оценка рисков", "Поиск админ-каталога: спецсимволы и кавычки", "/admin/catalog?q=%27%22%3B%20DROP%20TABLE%20costumeitems--"),
    ("DS-55", "Оценка рисков", "Поиск пользователей: XSS-строка", "/admin/user?q=%3Cscript%3Ealert(1)%3C/script%3E"),
]


def run_dataset_tests():
    admin = HttpClient()
    admin.login("admin@clown.ru", "admin123")

    results = []
    passed = 0
    failed = 0

    # 1. Прогон 35 наборов валидации формы добавления костюма
    for ds_id, method, desc, payload, expected_valid in COSTUME_ADD_DATASETS:
        form_data = {
            "name": payload["name"],
            "desc": f"Автопрогон {ds_id}",
            "tariff": payload["tariff"],
            "categoryid": payload["categoryid"],
            "themeid": payload["themeid"],
            "status": "1",
        }
        code, _, body = admin.post("/admin/catalog/add", form_data)
        html = body.decode("utf-8", errors="replace")

        has_php_err = any(m in html for m in ("Fatal error", "Parse error", "Uncaught mysqli_sql_exception"))
        has_validation_alert = "alert-danger" in html
        is_accepted = (code == 200) and (not has_validation_alert) and ("Каталог костюмов" in html)

        ok = (not has_php_err) and (is_accepted == expected_valid)

        # Если запись была создана (валидный набор) — сразу удаляем её, чтобы не засорять БД
        if is_accepted:
            q = urllib.parse.quote(f"Автопрогон {ds_id}")
            _, _, s_body = admin.get(f"/admin/catalog?q={q}")
            s_html = s_body.decode("utf-8", errors="replace")
            ids = re.findall(r"/admin/catalog/edit/\?id=(\d+)", s_html)
            for cid in ids:
                admin.post("/admin/catalog/delete", {"id": cid, "delete": "delete"})

        status_str = "PASS" if ok else "FAIL"
        if ok:
            passed += 1
        else:
            failed += 1
        results.append({
            "id": ds_id,
            "method": method,
            "description": desc,
            "expected": "Принято" if expected_valid else "Отклонено валидацией",
            "actual": "Принято" if is_accepted else ("Ошибка PHP" if has_php_err else "Отклонено валидацией"),
            "status": status_str,
        })

    # 2. Прогон 20 наборов параметризованных запросов и фильтров
    for ds_id, method, desc, path in QUERY_FILTER_DATASETS:
        code, _, body = admin.get(path)
        html = body.decode("utf-8", errors="replace")
        has_php_err = any(m in html for m in ("Fatal error", "Parse error", "Uncaught mysqli_sql_exception", "Warning:"))
        ok = (code == 200) and (not has_php_err)
        status_str = "PASS" if ok else "FAIL"
        if ok:
            passed += 1
        else:
            failed += 1
        results.append({
            "id": ds_id,
            "method": method,
            "description": desc,
            "expected": "HTTP 200, без ошибок БД/PHP",
            "actual": f"HTTP {code}, {'ошибка PHP' if has_php_err else 'без ошибок'}",
            "status": status_str,
        })

    # Сохранение JSON-отчёта
    report_path = os.path.join(os.path.dirname(__file__), "test_results.json")
    with open(report_path, "w", encoding="utf-8") as f:
        json.dump(
            {"total": len(results), "passed": passed, "failed": failed, "results": results},
            f,
            ensure_ascii=False,
            indent=2,
        )

    print(f"\n=== РЕЗУЛЬТАТЫ ПРОГОНА НА {len(results)} НАБОРАХ ВХОДНЫХ ДАННЫХ ===")
    print(f"Пройдено: {passed} / {len(results)} | Провалено: {failed}")
    for r in results:
        if r["status"] != "PASS":
            print(f"  [FAIL] {r['id']} ({r['description']}): ожидалось '{r['expected']}', получено '{r['actual']}'")
    print(f"Подробный отчёт сохранён в: {report_path}")
    return failed == 0


if __name__ == "__main__":
    success = run_dataset_tests()
    sys.exit(0 if success else 1)
