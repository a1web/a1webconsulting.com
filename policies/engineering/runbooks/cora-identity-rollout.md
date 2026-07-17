# Cora Identity Rollout Runbook

Execute this runbook as Cora using direct browser and MCP access. Do not disconnect or replace Stan's existing `scarver2` GitHub connection.

## 1. Fastmail

Using the A1Web Fastmail administrator account:

1. Create `cora@a1webconsulting.com` as Cora's dedicated address or mailbox identity suitable for GitHub account recovery and notifications.
2. Create `zac@a1webconsulting.com` and forward it to `zacthesickest@icloud.com`.
3. Create `artemis@a1webconsulting.com` and forward it to `zacthesickest@icloud.com`.
4. Verify each address by sending inbound test messages and confirming delivery.
5. Do not expose passwords, recovery codes, or passkeys in repositories, issues, pull requests, chat logs, or agent memory.

## 2. GitHub machine-user account

1. Create GitHub username `a1web-cora` using `cora@a1webconsulting.com`.
2. Set display name to `Cora`.
3. Use a professional generated avatar approved at Deputy's discretion.
4. Profile copy should present Cora as an A1Web engineering team member. Do not characterize her as AI or impersonate Stan.
5. Configure authenticator-based 2FA and a passkey.
6. Give recovery codes directly to Stan for storage in Apple Notes. Do not retain extra plaintext copies.
7. Configure signed commits and verify GitHub displays them as Verified.

## 3. A1Web organization

1. Invite `a1web-cora` as an organization member, never an owner.
2. Grant access through selected repositories only.
3. Initially select every repository currently in the A1Web organization.
4. Do not automatically include future repositories; add them deliberately.
5. Assign Write or Maintain permission as needed. Never grant Admin solely for implementation convenience.
6. Ensure Cora has no branch-protection or ruleset bypass role.

## 4. Dedicated connector

1. Preserve Stan's ChatGPT/GitHub connection authenticated as `scarver2`.
2. In Cora's own authenticated browser/session, connect the GitHub connector or MCP endpoint as `a1web-cora`.
3. Confirm identity with a harmless test operation before implementation work.
4. Never reuse Stan's token, browser session, SSH key, or GitHub credential for Cora-authored work.

## 5. Organization rulesets

Create organization rulesets targeting every `main` and `master` branch across selected repositories. Configure:

- Require pull requests before merge
- Require at least one approving review
- Require CODEOWNERS review where CODEOWNERS applies
- Dismiss stale approvals after new commits
- Require approval of the most recent reviewable push
- Require all conversations resolved
- Require available tests/specs and lint checks
- Block force pushes
- Block branch deletion
- Restrict merge method to squash through repository settings
- Apply rules to administrators; emergency bypass must be explicit and documented
- Do not grant Cora bypass authority

Do not add required status-check names until those checks have run and their exact stable names are known. Add repository-specific test/spec/lint checks after verification.

## 6. Repository governance files

Roll out, through reviewed pull requests, the standard A1Web files to active repositories:

- `.github/pull_request_template.md`
- `.github/CODEOWNERS`
- Applicable policy references or links

Default CODEOWNERS owner is `@scarver2`. Add other human reviewers only through explicit delegation.

## 7. Verification pull request

Create a non-production test branch and pull request as `a1web-cora` in a suitable repository.

Verify:

- GitHub attributes branch, commits, and PR to `a1web-cora`
- Cora cannot approve her own PR
- `scarver2` is requested as reviewer
- Required conversations and checks are enforced
- Stan can approve natively
- Cora can squash-merge only after Stan explicitly directs the merge
- The audit log clearly distinguishes implementation, approval, direction, and merge execution

## 8. Artemis follow-on

Prepare a separate Artemis identity rollout. Artemis is Zac's agent and may never receive organization or repository permissions exceeding Zac's effective permissions. Create a permission comparison before granting access, and reduce Artemis's permissions whenever Zac's are reduced.
