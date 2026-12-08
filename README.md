# Archeoscope

> Unearth the domains buried in your code.

Archeoscope is a method kit for strategic Domain-Driven Design (DDD) on existing systems. Use it when you must understand an existing codebase: its subdomains, its bounded contexts, the Ubiquitous Language inside each boundary, and the context map between them.

The kit starts from a fresh context. It needs no notebooks and no earlier notes. The documents in this repository are the knowledge base.

## Contents

The kit is a set of method documents and an agent skill. They run the same analysis each time, in the steps below.

1. **Concepts** — `strategic-ddd-outline.md`: what strategic DDD is (epistemic and operational views) and the pattern glossary, including §3.3 context mapping.
2. **Current state** — `reverse-engineering-guideline.md`: how to map an existing codebase. Start from the code. Produce current-state subdomains, bounded contexts, and a context map. Test each boundary on the language and rules that hold inside it. Use EventStorming only to fill gaps; the operator supplies the business knowledge.
3. **Transition** — `transition-planning.md`: how to turn current-state findings into a preserve, protect, change plan and an extraction sequence.

Step 2 also carries **shape marks**: `shape-examples/php/` gives each boundary and model shape its own PHP file — the question, the evidence to look for, and an anti/positive pair in comments and code. A mark supports a weak boundary; it never draws one.

The ledger, `ddd-index.md`, is the sole entry point. It lists the goals and exactly which documents to load for each.

## Diagram checker

The documents need no runtime. Only `tools/mmd-verify.sh` does. It checks that each Mermaid diagram in a Markdown file compiles:

```
tools/mmd-verify.sh reverse-engineering-guideline.md
```

Prerequisites:

- `mmdc` — the Mermaid CLI, installed globally: `npm i -g @mermaid-js/mermaid-cli`
- Python 3
- A Chromium-capable environment

The script deletes its `work/` directory on each run and writes no files to `/tmp`.

## Using the skill

In a Pi harness, run:

```
/skill:ddd-reverse-engineer https://github.com/OWNER/REPO
```

The skill clones the repository (HTTPS only; it rejects embedded credentials) and follows the current-state route in `ddd-index.md`. It reads `PI_MODEL` and `PI_REASONING_LEVEL` to name the run directory. Where GitHub access is available, it uses the `gh` CLI to find linked docs, issues, PRs, and wiki pages; if a source is not accessible, it records that and continues. The skill is plain Markdown, so other harnesses can load it, but must supply those two environment variables.

## Repository layout

```
README.md                                  this file
LICENSE                                    MIT license
.gitignore                                 excludes run artifacts and tool scratch
ddd-index.md                               ledger, sole entry point
strategic-ddd-outline.md                   concepts
reverse-engineering-guideline.md           current-state discovery method
transition-planning.md                     transition and improvement
shape-examples/php/                         one shape per PHP file: question, evidence cue, anti/positive pair
AGENTS.md                                  working conventions for agent sessions
.pi/skills/ddd-reverse-engineer/SKILL.md   thin project skill
tools/mmd-verify.sh                        mermaid verification script
tools/mmd-verify/puppeteer-config.json     mmdc config
```

Note: `.pi/ddd-runs/` (per-run checkouts and analyses of external repositories) is intentionally ignored and never part of this package.

## License

MIT, see `LICENSE`.
