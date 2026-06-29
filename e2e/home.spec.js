import { test, expect } from '@playwright/test';

test('página inicial carrega', async ({ page }) => {
    await page.goto('/');
    await expect(page).toHaveTitle(/Imob\+/i);
});

test('página de login carrega', async ({ page }) => {
    await page.goto('/login');
    await expect(page.getByRole('button', { name: 'Entrar' })).toBeVisible();
});

test('assistente de IA visível na home', async ({ page }) => {
    await page.goto('/');
    await expect(page.locator('#ai-assistant-toggle')).toBeVisible();
});

test('cadastro carrega', async ({ page }) => {
    await page.goto('/cadastro');
    await expect(page.getByText(/imobiliária|trial/i).first()).toBeVisible();
});

test('página legal carrega', async ({ page }) => {
    await page.goto('/termos');
    await expect(page.getByText(/termos/i).first()).toBeVisible();
});
