#!/usr/bin/env python3
"""
Автоматизированный функциональный тест для ИС «ClownMVC»
(Магазин по аренде карнавальных костюмов).

Покрывает требования методических указаний по дисциплине «Программная инженерия»:
  - ТК-1: Аутентификация и разграничение прав доступа (Администратор / Клиент / Гость)
  - ТК-2: CRUD-операции для костюмов и связь M:N с размерами (costume_sizes)
  - ТК-3: Управление справочниками (order_status, userlevel) и ссылочная целостность
  - ТК-4: Поиск по реквизитам в таблицах БД и устойчивость к SQL-инъекциям
  - ТК-5: 3 аналитических SQL-запроса и экспорт отчёта в MS Excel (.xlsx)
  - ТК-6: Интерфейсные требования (выпадающее меню «Файл» и пункт «Справка»)
"""

import http.cookiejar
import io
import os
import re
import unittest
import urllib.error
import urllib.parse
import urllib.request
import zipfile

BASE_URL = os.environ.get("CLOWN_BASE_URL", "http://localhost:8080")


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


class HttpClient:
    """Лёгкий HTTP-клиент с поддержкой cookies на базе стандартной библиотеки Python."""

    def __init__(self, base_url=BASE_URL):
        self.base_url = base_url.rstrip("/")
        self.cj = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.cj))
        self.no_redirect_opener = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(self.cj),
            NoRedirect(),
        )

    def get(self, path, follow_redirects=True):
        url = self.base_url + path
        opener = self.opener if follow_redirects else self.no_redirect_opener
        try:
            with opener.open(url, timeout=10) as resp:
                return resp.status, dict(resp.headers), resp.read()
        except urllib.error.HTTPError as e:
            return e.code, dict(e.headers), e.read()

    def post(self, path, data, follow_redirects=True):
        url = self.base_url + path
        encoded = urllib.parse.urlencode(data).encode("utf-8")
        req = urllib.request.Request(url, data=encoded, method="POST")
        req.add_header("Content-Type", "application/x-www-form-urlencoded")
        opener = self.opener if follow_redirects else self.no_redirect_opener
        try:
            with opener.open(req, timeout=10) as resp:
                return resp.status, dict(resp.headers), resp.read()
        except urllib.error.HTTPError as e:
            return e.code, dict(e.headers), e.read()

    def login(self, email, password):
        return self.post("/user/login", {"email": email, "password": password, "login": "1"})


class TestClownMVCAutomated(unittest.TestCase):
    def _assert_no_php_errors(self, html_text):
        for marker in ("Fatal error", "Parse error", "Uncaught mysqli_sql_exception", "Warning:"):
            self.assertNotIn(marker, html_text, f"Обнаружена ошибка PHP: {marker}")

    def test_01_auth_and_access_control(self):
        """ТК-1: Проверка аутентификации и разграничения прав доступа."""
        # Гость не допускается в админ-панель и к деталям заказа
        guest = HttpClient()
        code, headers, _ = guest.get("/admin/order/detail?id=1", follow_redirects=False)
        self.assertEqual(code, 302)
        self.assertIn("/user/login", headers.get("Location", ""))

        # Обычный клиент не допускается в админ-панель
        client = HttpClient()
        client.login("ivan@example.com", "client123")
        code, headers, _ = client.get("/admin", follow_redirects=False)
        self.assertEqual(code, 302)
        self.assertIn("/user", headers.get("Location", ""))

        # Администратор успешно входит в админ-панель
        admin = HttpClient()
        admin.login("admin@clown.ru", "admin123")
        code, _, body = admin.get("/admin")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self._assert_no_php_errors(html)
        self.assertIn("Главная страница админ-панели", html)

    def test_02_costume_crud_and_mn_sizes(self):
        """ТК-2: Добавление, поиск, редактирование, связь M:N (размеры) и удаление костюма."""
        admin = HttpClient()
        admin.login("admin@clown.ru", "admin123")

        unique_name = "Автотест Пират Карибский"
        code, _, body = admin.post(
            "/admin/catalog/add",
            {
                "name": unique_name,
                "desc": "Тестовое описание костюма для автотеста",
                "tariff": "1750",
                "categoryid": "1",
                "themeid": "5",
                "status": "1",
                "size_enabled[1]": "1",
                "size_qty[1]": "2",
                "size_enabled[2]": "1",
                "size_qty[2]": "0",
            },
        )
        self.assertEqual(code, 200)
        html = body.decode("utf-8", errors="replace")
        self._assert_no_php_errors(html)
        self.assertIn(unique_name, html)

        # Поиск созданного костюма в админке и извлечение его ID
        q = urllib.parse.quote(unique_name)
        code, _, body = admin.get(f"/admin/catalog?q={q}")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self.assertIn(unique_name, html)
        match = re.search(r"/admin/catalog/edit/\?id=(\d+)", html)
        self.assertIsNotNone(match, "Не удалось найти ID созданного костюма")
        costume_id = match.group(1)

        try:
            # Проверка отображения размеров и наличия в клиентской карточке
            code, _, body = admin.get(f"/catalog/detail?id={costume_id}")
            detail_html = body.decode("utf-8", errors="replace")
            self.assertEqual(code, 200)
            self._assert_no_php_errors(detail_html)
            self.assertIn("в наличии: 2 шт.", detail_html)
            self.assertIn("нет в наличии", detail_html)
        finally:
            # Очистка: удаление тестового костюма
            code, _, _ = admin.post("/admin/catalog/delete", {"id": costume_id, "delete": "delete"})
            self.assertEqual(code, 200)

    def test_03_dictionaries_and_referential_integrity(self):
        """ТК-3: Управление справочником статусов заказов и проверка целостности."""
        admin = HttpClient()
        admin.login("admin@clown.ru", "admin123")

        # Проверка защиты от удаления используемого статуса (id=1 используется в заказах)
        code, _, body = admin.get("/admin/orderstatus/delete?id=1")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self.assertIn("Невозможно удалить статус", html)

        # Добавление и последующее удаление тестового статуса
        code, _, body = admin.post(
            "/admin/orderstatus/add",
            {
                "name": "autotest_status",
                "displayname": "Автотест-статус",
                "badgeclass": "badge-purple",
                "color": "#800080",
                "status": "1",
            },
        )
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self._assert_no_php_errors(html)
        self.assertIn("Автотест-статус", html)

        match = re.search(r"autotest_status.*?/admin/orderstatus/delete\?id=(\d+)", html, re.S)
        self.assertIsNotNone(match, "Не найден ID созданного статуса")
        status_id = match.group(1)
        admin.post("/admin/orderstatus/delete", {"id": status_id, "delete": "1"})

    def test_04_search_and_sqli_protection(self):
        """ТК-4: Поиск по реквизитам в таблицах БД и устойчивость к SQL-инъекциям."""
        admin = HttpClient()
        admin.login("admin@clown.ru", "admin123")

        # Поиск по пользователям
        code, _, body = admin.get("/admin/user?q=ivan")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self._assert_no_php_errors(html)
        self.assertIn("Петров", html)

        # Поиск по заказам
        code, _, body = admin.get("/admin/order?status=5")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self._assert_no_php_errors(html)

        # Проверка устойчивости к SQL-инъекции в фильтре каталога
        code, _, body = admin.get("/catalog?category=1%27%20OR%201=1&tariffmin=abc")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self._assert_no_php_errors(html)

    def test_05_reports_and_excel_export(self):
        """ТК-5: Выполнение 3 SQL-запросов и экспорт отчётов в MS Excel (.xlsx)."""
        admin = HttpClient()
        admin.login("admin@clown.ru", "admin123")

        code, _, body = admin.get("/admin/report?min_tariff=1000&max_tariff=2500&themeid=1")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self._assert_no_php_errors(html)
        self.assertIn("Запрос 1 (Простой)", html)
        self.assertIn("Запрос 2 (С параметрами)", html)
        self.assertIn("Запрос 3 (Многотабличный JOIN)", html)

        # Проверка выгрузки всех 3 отчётов в валидный XLSX (OpenXML)
        for report_type in ("orders", "param", "simple"):
            code, headers, content = admin.get(f"/admin/report/export?type={report_type}")
            self.assertEqual(code, 200)
            self.assertIn("spreadsheetml.sheet", headers.get("Content-Type", ""))
            self.assertTrue(content.startswith(b"PK"), f"Файл {report_type} не является валидным ZIP/XLSX")
            with zipfile.ZipFile(io.BytesIO(content)) as zf:
                names = zf.namelist()
                self.assertIn("xl/workbook.xml", names)
                self.assertIn("xl/worksheets/sheet1.xml", names)
                sheet_xml = zf.read("xl/worksheets/sheet1.xml").decode("utf-8")
                self.assertIn("<row r=\"1\">", sheet_xml)

    def test_06_dropdown_menu_and_help_modal(self):
        """ТК-6: Наличие выпадающего меню «Файл» и пункта «Справка» с информацией о ПО."""
        admin = HttpClient()
        admin.login("admin@clown.ru", "admin123")

        code, _, body = admin.get("/admin")
        html = body.decode("utf-8", errors="replace")
        self.assertEqual(code, 200)
        self.assertIn('id="fileMenuDropdown"', html)
        self.assertIn('id="helpModal"', html)
        self.assertIn("Горбатых Никита Андреевич", html)
        self.assertIn("Программная инженерия", html)


if __name__ == "__main__":
    unittest.main(verbosity=2)
