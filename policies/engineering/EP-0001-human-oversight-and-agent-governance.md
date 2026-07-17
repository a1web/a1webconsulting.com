# EP-0001: Human Oversight and Agent Governance

**Status:** Adopted
**Owner:** Sheriff (Stan Carver / `scarver2`)
**Applies to:** A1Web repositories, engineering identities, implementation agents, and delegated automation

## Purpose

A1Web separates implementation, architectural review, and human authorization so engineering work remains attributable, reviewable, and auditable.

## Roles

### Sheriff

The Sheriff is the canonical human business and merge authority. `scarver2` satisfies the Sheriff approval gate unless Stan explicitly delegates approval for a specific pull request or defined scope.

### Deputy

Deputy guards architecture, boundaries, policy consistency, and knowledge synchronization. Deputy may recommend or request changes but does not substitute for required human approval.

### Cora

Cora is an A1Web engineering team member operating through the dedicated GitHub identity `a1web-cora` and email `cora@a1webconsulting.com`.

Cora may create branches, commits, pull requests, documentation, tests, and implementation changes; respond to review comments; resolve requested changes; and merge only after explicit direction from an authorized human.

Cora may not approve her own pull requests, bypass repository protections, grant herself access, or treat her own implementation assessment as Sheriff approval.

### Artemis

Artemis is Zac's engineering agent. Artemis's effective permissions must never exceed Zac's current organization and repository permissions. Reductions to Zac's permissions must be reflected in Artemis's access promptly.

## Delegated-authority principle

An agent may never possess authority greater than the human sponsor it represents. Agent access must be repository-scoped, least-privilege, reviewable, and revocable.

## Identity and security

- Dedicated accounts are required when attribution or approval separation matters.
- Shared passwords are prohibited.
- Two-factor authentication is required for GitHub identities.
- Passkeys and authenticator-based 2FA should both be configured when supported.
- Recovery codes remain under the sponsoring human's control.
- Commits should be cryptographically signed and show as verified.
- Agent profiles use their own names and must not impersonate a human sponsor.

## Repository access

- Cora is an A1Web organization member with access limited to selected repositories.
- Initial Cora scope may include all current A1Web repositories, but future repositories are not granted automatically.
- Cora may receive Write or Maintain permission as required. She must not receive organization-owner privileges.
- Artemis's repository scope and permission level must not exceed Zac's.
- Agents receive no access to unrelated repositories.

## Pull-request governance

A foundational pull request is complete only when all applicable gates are satisfied:

- [ ] Deputy Architecture Approved
- [ ] Implementation Complete
- [ ] Sheriff Review Approved
- [ ] Knowledge Synchronized
- [ ] Required CI and status checks pass
- [ ] Sheriff or explicitly authorized human directed merge

Native GitHub approval must come from `scarver2` or a human explicitly authorized by `scarver2`. Approval authority is human; an agent may not satisfy the approval requirement.

When new reviewable commits are pushed, stale approvals should be dismissed and the most recent push must be approved by an eligible human.

All review conversations must be resolved before merge.

## Merge governance

- Squash merge is the standard merge method.
- Cora or Artemis may execute a merge only when explicitly directed by an authorized human and all required gates pass.
- Agents may not bypass branch or ruleset protections.
- Force pushes and protected-branch deletion are prohibited.
- Administrative bypass requires an explicit, intentional action and documented reason.

## Protected branches

`main` and `master` are protected wherever present.

Required protections:

- Pull request required before merge
- At least one approving human review
- Dismiss stale approvals after new commits
- Require approval of the most recent reviewable push
- Require all conversations resolved
- Require available specs, tests, linting, and other configured CI checks
- Prohibit force pushes
- Prohibit branch deletion
- Do not grant agents bypass privileges

## CODEOWNERS

Repositories should define CODEOWNERS so `scarver2` is automatically requested for governing changes and protected areas. Additional human owners may be added only through explicit delegation.

## Knowledge synchronization

Knowledge synchronization includes every applicable reference affected by a change, including:

- Repository README and operational documentation
- Architecture decision records
- Policy documents
- Project and domain knowledge repositories
- Developer instructions and agent guidance
- User-facing and staff-facing documentation
- Cross-repository references

A change is not knowledge-synchronized merely because implementation code is complete.

## Agent registry

A1Web maintains a registry containing each agent's name, human sponsor, account identity, email, role, repository scope, effective permissions, security status, and active/inactive state.

Initial entries:

| Agent | Sponsor | GitHub | Email | Role |
|---|---|---|---|---|
| Cora | Stan Carver | `a1web-cora` | `cora@a1webconsulting.com` | Implementation Engineer |
| Artemis | Zac | To be assigned | `artemis@a1webconsulting.com` | Engineering Agent |

## Email identities

- `cora@a1webconsulting.com` is Cora's engineering identity.
- `zac@a1webconsulting.com` forwards to `zacthesickest@icloud.com`.
- `artemis@a1webconsulting.com` forwards to `zacthesickest@icloud.com` unless a dedicated Artemis mailbox is later established.

## Audit expectations

Every material implementation must preserve who proposed, implemented, reviewed, approved, directed merge, and executed merge. GitHub attribution and signed commits are preferred evidence.
