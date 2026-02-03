# Ruční spuštění Cursor Code Review

Workflow **cursor-code-review-manual.yml** se v záložce Actions zobrazí a půjde spustit tlačítkem **Run workflow** až poté, kdy je soubor workflow na **výchozí větvi** repozitáře (např. `master`).

- Po **mergu PR** s tímto workflow na výchozí větev se v Actions objeví položka „Run Cursor code review on chosen PR (manual trigger)“ a půjde spustit ručně s vyplněním čísla PR.

- **Před mergem** lze workflow spustit z příkazové řádky (GitHub CLI):

  ```bash
  gh workflow run cursor-code-review-manual.yml --ref ci/cursor-code-review -f pr_number=CISLO_PR
  ```

  (Nahraďte `CISLO_PR` číslem pull requestu a v případě jiné větve i `ci/cursor-code-review`.)
