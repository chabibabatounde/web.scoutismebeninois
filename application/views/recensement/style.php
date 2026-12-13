<style type="text/css">
	.recensement .etapes { display: flex; gap: 8px; margin-bottom: 30px; }
	.recensement .etape { flex: 1; text-align: center; padding: 10px 5px; background: #f9f9ff; color: #777777; font-family: "Lora", serif; font-size: 14px; border-bottom: 3px solid #ececec; }
	.recensement .etape.active { color: #050a2d; border-bottom-color: #050a2d; font-weight: bold; }
	.recensement .form-page { display: none; }
	.recensement .form-page.active { display: block; }
	.recensement .page-title { color: #050a2d; margin-bottom: 25px; }
	.recensement .page-title i { margin-right: 8px; }
	.recensement label.champ { font-size: 13px; color: #777777; margin-bottom: 4px; }
	.recensement .form-control.is-invalid, .recensement .nice-select.is-invalid { border-color: #dc3545; }
	.recensement .nice-select { border: 1px solid #ced4da; }
	.recensement .recap .ligne { padding: 8px 0; margin-left: 0; margin-right: 0; border-bottom: 1px dashed #ececec; }
	.recensement .recap strong { color: #050a2d; }
	.recensement .recap i { width: 18px; margin-right: 6px; }
	.recensement .navigation { display: flex; justify-content: space-between; margin-top: 30px; }
	.recensement .navigation .primary-btn { margin-left: auto; }
	.recensement .secondary-btn { line-height: 48px; padding: 0 35px; background: transparent; border: 1px solid #050a2d; color: #050a2d; font-family: "Lora", serif; cursor: pointer; }
	@media (max-width: 576px) { .recensement .etape { font-size: 11px; } }
</style>
