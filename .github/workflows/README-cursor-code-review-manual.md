# Ruční spuštění Cursor Code Review

Workflow **cursor-code-review-manual.yml** se v záložce Actions zobrazí a půjde spustit tlačítkem **Run workflow** až poté, kdy je soubor workflow na **výchozí větvi** repozitáře (např. `master`).

- Po **mergu PR** s tímto workflow na výchozí větev se v Actions objeví položka „Run Cursor code review on chosen PR (manual trigger)“ a půjde spustit ručně s vyplněním čísla PR.

- **Před mergem** lze workflow spustit z příkazové řádky (GitHub CLI):

  ```bash
  gh workflow run cursor-code-review-manual.yml --ref ci/cursor-code-review -f pr_number=CISLO_PR
  ```

  (Nahraďte `CISLO_PR` číslem pull requestu a v případě jiné větve i `ci/cursor-code-review`.)

## Ikona / avatar u komentářů

Komentáře z workflow se zobrazují pod účtem **github-actions[bot]** s výchozí ikonou GitHub Actions. Avatar tohoto bota nelze měnit.

Pokud chcete vlastní ikonu (např. srandovní AI/robot maskot), je potřeba použít **GitHub App** s vlastním avatarem: vytvořte App v [GitHub Settings → Developer settings → GitHub Apps](https://github.com/settings/apps), nainstalujte ji do repozitáře a v workflow používejte token z App místo `GITHUB_TOKEN`; komentáře pak ponesou jméno a ikonu vaší App.
