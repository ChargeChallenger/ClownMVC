#!/usr/bin/env python3
"""Единый запуск всех автоматизированных тестов ИС «ClownMVC»."""

import sys
import unittest

from test_automated_suite import TestClownMVCAutomated
from test_dataset_50 import run_dataset_tests


def main():
    print("=== 1. ЗАПУСК АВТОМАТИЗИРОВАННЫХ ФУНКЦИОНАЛЬНЫХ ТЕСТОВ (ТК-1..ТК-6) ===")
    suite = unittest.defaultTestLoader.loadTestsFromTestCase(TestClownMVCAutomated)
    runner = unittest.TextTestRunner(verbosity=2)
    res = runner.run(suite)

    print("\n=== 2. ЗАПУСК ТЕСТА НА 55 НАБОРАХ ВХОДНЫХ ДАННЫХ (ТК-7) ===")
    ds_ok = run_dataset_tests()

    all_ok = res.wasSuccessful() and ds_ok
    print("\n=== ИТОГ:", "ВСЕ ТЕСТЫ УСПЕШНО ПРОЙДЕНЫ ===" if all_ok else "ЕСТЬ ОШИБКИ ===")
    sys.exit(0 if all_ok else 1)


if __name__ == "__main__":
    main()
