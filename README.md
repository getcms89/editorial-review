# Editorial review

Enable **Editorial review** under **Extensions → Plugins**. Choose the provider,
model and API key in **Extensions → AI settings → Change provider and keys**. The plugin
starts disabled. Upgraded installations can reuse an existing encrypted editorial
key until an administrator replaces or removes it in the shared settings.

In the page or blog post editor, choose **Review draft**. CMS89 saves pending edits, then sends the saved title, body text and, for posts, excerpt to the configured provider. Reviews can take up to 60 seconds with Mistral Large (`mistral-large-latest` or `mistral-large-4`) and up to 25 seconds with other models. Each suggestion quotes the draft, describes the issue and offers a change or a question. The editor decides what to change.

The latest successful review is stored with the saved version. Requesting the same review again reuses it when the text and provider settings still match. Editing the draft makes earlier feedback out of date. Failed or incomplete checks can be retried. Saving, publishing and scheduling work independently of review and provider availability.

Disabling the plugin hides the editor action and stops new reviews. It preserves settings, credentials and saved feedback. Deleting a page or post removes its feedback. Apply the Doctrine migration when deploying the package.

## About this repository

This plugin is part of [CMS89](https://github.com/getcms89/cms89), free software under the GNU General Public License v3.0 or later. It is developed in the CMS89 monorepo, in `packages/editorial-review`; this repository is a read-only copy for Composer, so send issues and pull requests to the monorepo.
