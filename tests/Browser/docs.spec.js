import { expect, test } from '@playwright/test'
import { collectConsole, errors, fields, problems, settle } from './helpers.js'

// The Basic Usage example of the documentation, as written there.
const field = (page, property) => page.locator(`input[wire\\:model="${property}"]`)
const tagsOf = (page, property) => field(page, property).evaluate((element) => {
    const tagify = element.__tagify

    return tagify ? tagify.getCleanValue().map((tag) => tag.value) : null
})

async function add(page, property, text) {
    await field(page, property).locator('xpath=preceding-sibling::tags[1]').locator('.tagify__input').focus()
    await page.keyboard.type(text)
    await page.keyboard.press('Enter')
    // data-suggest keeps the suggestion list open, over the next field.
    await page.keyboard.press('Escape')
}

test('runs the Basic Usage example of the documentation', async ({ page }) => {
    const logged = collectConsole(page)

    await page.goto('/docs')
    await fields(page, 2)

    expect(await tagsOf(page, 'skills')).toEqual(['php'])

    // Plain wire:model sends the change with the component's next request.
    await add(page, 'skills', 'laravel')
    await settle(page)
    await expect(page.locator('#skills-value')).toHaveText('["php"]')
    await page.click('#refresh')
    await expect(page.locator('#skills-value')).toHaveText('["php","laravel"]')

    await page.click('#use-livewire')
    await expect(page.locator('#skills-value')).toHaveText('["livewire"]')
    await expect.poll(() => tagsOf(page, 'skills')).toEqual(['livewire'])

    for (const keyword of ['seo', 'a', 'b', 'c', 'd', 'e']) {
        await add(page, 'keywords', keyword)
        await settle(page)
    }

    await page.click('#refresh')
    await expect(page.locator('#keywords-value')).toHaveText('[{"value":"seo"},{"value":"a"},{"value":"b"},{"value":"c"},{"value":"d"}]')
    expect(await errors(page)).toEqual([])
    expect(problems(logged)).toEqual([])
})
