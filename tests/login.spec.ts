import { test, expect } from '@playwright/test';

const URL_BASE = 'https://jackson-vendas.molacorban.com.br';
const EMAIL = 'marcio.junior@molacorban.com.br';
const SENHA = 'show.de.mola';

test('login com sucesso', async ({ page }) => {
  await page.goto(URL_BASE);

  // Aguarda a página carregar
  await page.waitForLoadState('networkidle');

  // Captura screenshot da tela de login
  await page.screenshot({ path: 'screenshots/01-tela-login.png', fullPage: true });

  // Preenche o email
  await page.getByPlaceholder(/e-?mail/i).fill(EMAIL);

  // Preenche a senha
  await page.getByPlaceholder(/senha/i).fill(SENHA);

  // Captura screenshot com campos preenchidos
  await page.screenshot({ path: 'screenshots/02-campos-preenchidos.png', fullPage: true });

  // Clica no botão de login
  await page.getByRole('button', { name: /entrar|login|acessar/i }).click();

  // Aguarda navegação após login
  await page.waitForLoadState('networkidle');
  await page.waitForTimeout(3000);

  // Captura screenshot após login
  await page.screenshot({ path: 'screenshots/03-apos-login.png', fullPage: true });

  // Verifica que saiu da tela de login
  await expect(page).not.toHaveURL(/login/);
});
