# 👋💻😅 Welcome to Automattic’s Coding Test

We’re excited to welcome you to the code test; a member of our team will be available to answer your questions in your Slack channel.

We documented the requirements of the deliverable in this README. If you have questions, we’d love to answer them rather than have you rely on assumptions.

⚠️ Please, do not share the contents of the code test, or its solution. This is **not** open sourced, and should be treated as private information. 

## 🤹 Your Tasks
* Everything you need to do can be found in the Issues section.
* The PR review task is top priority - once you've completed it, let us know.

## ✅ What to pay attention to

These are all taken into consideration as part of our scoring criteria.

* Simplicity — we would consider it a win if the code is simple and easy to read. Please do not add any new packages or external dependencies to the project.
* Correctness — we look for solutions that correctly follow the guidelines from the list of deliverables and requirements.
* The solution should be easy to review — we are looking for detailed pull request descriptions, commit granularity, and [descriptive commit messages.](#what-is-a-descriptive-commit-message)
* Design and code quality — we pay attention to separation of concerns, abstractions, naming.
* Backwards compatibility — we expect that users who have already installed the plugin won’t have trouble upgrading.
* Error handling — there are many ways an application can fail, and we expect that errors are properly handled.
* Code changes should be focused on the tasks. You are welcome to change the code as necessary to achieve the tasks, **but please avoid rewriting the plugin or doing any major refactors** that are not related to the requirements of this code test.

## 😐 What _not_ to pay too much attention to

These are still important, but we thought for this test they would be a distraction.

* WordPress or PHP internals — the language should have familiar enough syntax, and we have tried to put some extra pointers about how WordPress works. Ideally, you shouldn't need more than a quick Google search to accomplish what you need. **We are not looking to test your PHP or WordPress skills, specifically.**
* PHP minimum version — WordPress core still works on PHP 5.6 (ancient). On WordPress.com, we run the latest PHP version, so no need to worry about that.
* Internationalization — normally an essential part of the development process because it allows people from all over the world to use our software. However, in this case, it would add too much complexity, so we decided to omit it for now.

## Knowing when you're done

### How long should this take?

The answer is "it depends". Some people complete it in 4 hours. Some take 8 hours. Some take more. Our intention is that it can be completed in 4 - 8 hours, but it may take longer depending on your level of comfort with this tech stack and a number of other variables. **Think of this time range as a guideline, rather than a rule.**

We will not track the time you spend on the task, and we don't track time for Automatticians, either. 

### Should I spend extra time adding extra features?

Please, don't add extra features. Prioritize and focus on the deliverables.

### I took 10hs to complete it, am I unqualified? should I just drop out of the process? 

**No :) The time it takes to complete the code test has no relationship with your likelihood of succeeding at Automattic.**

We know everyone has their own pace and workflows. What may take you an hour today could be 10 minutes tomorrow. Don't feel like you should self-select out if it takes longer than our guideline, _and don't spent an extra day adding nice to have features, either._

## 🎹 Development
👷 Everything should be already set up for you! We provide a cloud-based development environment using VS Code. We recommend using Chrome-based browsers, as Microsoft are still working out some issues in other browsers. If you run into any issues, please let us know, and we'll be there to help you as soon as possible.

* ***Cloud-based environment with VS Code:*** here is the link to get started <a id="vscode-url" href="https://9fa1ff4f1bb7.vscode.prod.devex.live">https://9fa1ff4f1bb7.vscode.prod.devex.live</a>. Use the password <code id="vscode-password">83251f97e20eb710e4e762497d0f8545</code> to login, and then wait until VSCode loads before you start working on the code.

* You have access to a `bash` terminal within VSCode, via the hamburger menu's Terminal item. You can run the WP CLI commands from it.

* ***Source control***: you will need to use `git` for source control. Please ensure you're familiar [with the basics](https://guides.github.com/introduction/git-handbook/) before starting out.

* When `git fetch`ing or `git push`ing via the terminal, you'll need to enter a Personal Access Token as your password for GitHub. Please [create a personal access token](https://help.github.com/en/github/authenticating-to-github/creating-a-personal-access-token-for-the-command-line) with the `repo` scope from [this settings page](https://github.com/settings/tokens/new), and keep it safe.

* If you would like to the check the org chart as seen by Rusty Inc. users, here is a link to the plugin page: <a id="plugin-url" href="https://9fa1ff4f1bb7.wp.prod.devex.live/wp-admin/admin.php?page=rusty-inc-org-chart">https://9fa1ff4f1bb7.wp.prod.devex.live/wp-admin/admin.php?page=rusty-inc-org-chart</a> - Use <code id="vscode-user">9fa1ff4f1bb7</code> as the username, and `83251f97e20eb710e4e762497d0f8545` as the password.

**We intentionally don’t track anything in your VS Code environment.** We don’t track time from Automatticians, as we trust our colleagues to make the best use of their time. The code test is no different. We trust you to do what is best for you. We provide an online environment to save you time, not track it.

### ⏸ Debugging PHP with XDebug

#### WP-CLI

1. Click the debugging icon on the VSCode sidebar.
2. Start XDebug by clicking “Play” for the “WP-CLI: Listen for XDebug” configuration, and add breakpoints as needed.
3. Run your WP CLI commands like this `XDEBUG_MODE=debug XDEBUG_TRIGGER=1 wp $SOME_CLI` where $SOME_CLI is the command you want to run. Example:  `XDEBUG_MODE=debug XDEBUG_TRIGGER=1 wp rusty sync-names`.

#### Web

Click the debugging icon on the VSCode sidebar, and you can start XDebug by clicking “Play” for the “Listen for XDebug” configuration. You will be able to add breakpoints on specific lines in the editor, and view the call stack etc. To activate the debugger when visiting the site, make sure to append the `XDEBUG_SESSION_START` param to either GET or POST parameters.

### ⏱ Profiling PHP with XDebug

#### WP-CLI

Run your WP CLI commands like this `XDEBUG_MODE=profile XDEBUG_TRIGGER=1 wp $SOME_CLI` where $SOME_CLI is the command you want to run. Example:  `XDEBUG_MODE=profile XDEBUG_TRIGGER=1 wp rusty sync-names`.

#### Web

Append `XDEBUG_PROFILE` param to either GET or POST parameters. The profiler will write to the `.cachegrind` folder, and you should download the files it outputs locally, using `kcachegrind`, or`qcachegrind` to open them. The URL will be `https://9fa1ff4f1bb7.wp.prod.devex.live/wp-content/plugins/rusty-inc-org-chart/.cachegrind/<file>`

### 🦺 Running tests

* For the PHP tests, run `phpunit` from your terminal in VSCode.

### 🧷 Running coding standards checks

* You can run `phpcs` from your terminal in VSCode. To fix linting issues, you can run `phpcbf` which will take care of most problems for you, and then run `phpcs` again to verify that there aren't any other linting issues.

## 🙋 Frequently Asked Questions

### About the test

#### The technologies are too foreign — what should I do? 

We have assumed familiarity with how a web server works, how to run a CLI script in a terminal, a C-based server-side language, and some browser and JavaScript knowledge. We have left some comments to guide you through the WordPress-specific bits, but certainly, _if you can't find an answer to your question with a quick Google search, ask us_. The goal is not to test the knowledge about a specific language or framework.

#### What is a descriptive commit message?

✅ It contains a header line (up to 50 chars) and optionally an additional body separated from the header by a line break.

✅ Is understandable even by seeing only the header of the message.

✅ Is unambiguous.

✅ Instead of only answering “what are the changes?” (we can already see that in the diff), it answers, “What are the changes for?”. In other words, it explains the motivation for the change.

### Technical issues

#### The tests aren't running

WordPress brings up database tables on every test run, and then brings them down. Forcefully ending the execution of the tests (i.e., : hitting `Ctrl+C` while `phpunit` is running) can leave the database in an unexpected state.

If you run into an issue where the tests do not run because of an error like “One or more database tables are unavailable. The database may need to be repaired.”, drop the tables that start with `wptests_` and try again. You can get access to the MySQL CLI through `wp db cli`.

If that doesn't solve it, let us know in the Slack channel so that we can help.

#### The WordPress/DB cloud instance cannot initialize

Each instance is quota limited to 500 MB - this likely is the cause for it. Usually, flushing the cachegrind cache by wiping the folder `wordpress/wp-content/plugins/rusty-inc-org-chart/.cachegrind/` resolves the issue. If this doesn't resolve it, please contact us.

#### I deleted the plugin directory accidentally

Please contact our recruiters to have your cloud instance re-initialized. Any changes that were pushed to the repository will persist, and conversely, any local (non-pushed) changes cannot be restored.
