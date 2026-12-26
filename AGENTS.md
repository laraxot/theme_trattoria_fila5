# AGENTS.md — Theme Trattoria

Owner: front office Trattoria, Folio/Volt, CSS, JS, Blade e accessibilita. Lavorare **solo su dev** e non sovrascrivere cambi concorrenti: verificare SHA del file e CI prima di cambiare.

## Read first
- [Scope ADR](docs/adr/0001-presentation-only.md)
- [Contratti](docs/contracts/README.md)
- [UI/UX canonical audit](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/audits/ui-ux-frontoffice-backoffice.md)
- [Design system](https://github.com/festionali/base_restaurant_fila5/blob/dev/DESIGN.md)
- [Second Brain](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/wiki/topics/restaurant-ui-ux.md)
- [BMAD Story](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/stories/restaurant-ui-ux-audit.md)

## Guardrails
- Folio/Volt senza controller FO; non iniettare HTML grezzo da input, non imporre autofocus/required in componenti riutilizzabili.
- Rispetta accessibilita WCAG, IT/EN, scopi di ruolo e stile terracotta/crema self-hosted.
- Prima riusare codice; evitare dipendenze/skill vendorizzate senza compatibilita e provenance.
- Eseguire i test sul database SQLite effimero; niente RefreshDatabase o produzione.
- Checkpoint dopo modifica: Pint, PHPStan full Modules, Pest pertinente, Playwright browser e screenshot reali su commit dev. Nessun PASS inventato.

## Done
Un finding diventa DONE soltanto con test negativo/positivo, SHA e run verificati, ADR/contratti e LLM Wiki aggiornati. Non dichiarare pronto il rilascio senza security/privacy/E2E transazionale.
