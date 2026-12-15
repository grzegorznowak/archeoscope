# Change Review Guideline — Test a Change Against the Big Picture

> Scope: this document guides a reviews of a PR guided by an existing current-state big picture. 

---

## 1. Main considerations for the review

- Does the change place domain logic where no bounded context owns it?
- Does it duplicate a rule that another context already owns?
- Does it leave an invariant unenforced, or add a writer outside the boundary?
- Does it break a data lifecycle that the map describes?
- Does the stated scope match the bounded contexts the change actually affects?
- Does it touch a surface the map missed?
- Does it create or repeat a known anti-shape?
- Does it pollute domain logic into views
- Does it contain cycles between components or dependencies

Inputs: one change reference and one or more big-picture maps. Output: a findings ledger with evidence and provenance, optional diagrams, and review notes that are either diff-anchored or standalone.

Do not review a system without a map. Without the map, the review has no independent boundary frame, and findings collapse into style opinions.

---

## 2. Input gate — fail fast

> *What this section is for:* stop before analysis when the map library or the change cannot support a review.

### 2.1 The two map roles

| Role | Covers | Supplies |
|---|---|---|
| **General map** | the whole system, or the area around the change | subdomains, bounded contexts, Ubiquitous Language, relationships, matrix, invariants, known findings |
| **Change-scoped map** | one change or one flow | changed surfaces, change-scoped risks, decisions, open questions |

A single complete map can serve both roles. Two maps are better when the general map is broad and the change map is deep.

### 2.2 Where the maps can live

- The **current run directory**: the map produced by the discovery run that supplies the baseline. In a discovery run this is usually `ddd-big-picture.md`.
- An **external path**: a map library, a checked-in document, or another run directory.
- **Both**. Use both when available.

The current run directory holds this invocation's artifacts. When the review follows a discovery run, it is that run's directory. If no run directory exists, create one outside the checkout with a unique name, and record the path.

Resolution order:

1. Paths named by the operator.
2. The current run directory.
3. Stop.

Explicit paths win over discovery. If an explicit path does not exist, stop and report the exact path. Do not fall back to a different map in silence.

### 2.3 Required sections, combined

| Section | Why the review needs it |
|---|---|
| Subdomain map | places business responsibility |
| Bounded contexts with candidate Ubiquitous Language | names the owner and its language |
| Context map and context ↔ subdomain matrix | shows crossings, overlap, and gaps |
| Aggregate candidates and invariants, or an explicit "none applicable" | defines what must hold at commit; absence is valid when code and rules support no candidate |
| Findings, risk register, or the discovery evidence board's open questions; or an explicit "none recorded" | enables two-way reconciliation |

The first four sections are boundary evidence. The fifth enables reconciliation; an explicit empty register or a stated "no applicable candidate" is valid. Changed surfaces may appear in the map, but the diff census is authoritative. Derive the set from the change in stage 1.

The combined library must supply all five sections, each present or explicitly marked absent with a reason ("not applicable" or "none recorded"). A change-scoped map can omit a section that the general map supplies.

If a required section is missing without an explicit absence mark, stop. Name the file and the missing section. Do not infer the section from memory, from the diff, or from an earlier review. Do not start with a partial frame.

### 2.4 Merge rules

- The general map supplies the stable frame: boundaries, language, matrix, invariants.
- The change-scoped map supplies the change: surfaces, scoped risks, decisions.
- On the changed surface, the change-scoped map is more specific.
- On any conflict, code evidence wins over both maps. Record the conflict in `map-corrections.md`.

---

## 3. Core idea

> *What this section is for:* the mental model that keeps the review evidence-based.

The map is a hypothesis. The change is a probe. A finding is one of these:

1. The change broke a rule that the map says must hold.
2. The change wrote a row or ran a flow that no mapped context owns.
3. The map missed a surface that the change proves exists.

The review has two jobs: test the change against the map, and test the map against the code. Both jobs produce findings. Only the first produces review comments on the change. The second updates the map library.

---

## 4. The engagement at a glance

> *What this section is for:* the stage order, the gates, and the evidence each stage must leave.

| Stage | Action | Exit evidence |
|---|---|---|
| 0 | Validate inputs | resolved map paths, required sections present or explicitly absent |
| 1 | Pin the change | base and head OIDs, diff census, added-line set |
| 2 | Place the change | context and subdomain per surface, claimed vs actual contexts, crossings, map gaps |
| 3 | Probe defects | unowned or duplicated logic, invariant and writer map |
| 4 | Trace the lifecycle | write path, keys, downstream consumers, erasure |
| 5 | Second read | diagrams rendered and checked when used |
| 6 | Reconcile | covered, partial, and one-sided items in both directions |
| 7 | Build the ledger | one evidence-backed claim per finding |
| 8 | Checkpoint | confirmed set, grouping, language, delivery |
| 9 | Deliver | verified anchors, existing threads read, notes posted |
| 10 | Record and return | findings, corrections, diagram and comment artifacts; paths and status |

---

## 5. The stages

### 5.1 Pin the change

> *What this section is for:* make the reviewed revision immutable before you judge it.

- Resolve base and head to commit OIDs. Never use a branch name as evidence.
- For a pull request, resolve the head through the forge API and fetch the head ref. Record both OIDs and the fetch time.
- Heads move. Re-pin before posting. Report any movement, and re-derive every line number.
- Use a read-only checkout. Do not edit application code during the review.
- Build the diff census:
  - `git diff --stat <base>...<head>` to size the surface;
  - `git diff -U0 <base>...<head> -- <path>` and parse each `@@ -a,b +c,d @@` hunk to build the added-line set;
  - classify files: new, moved or extracted, modified, tests, docs, generated.

The diff defines scope. The description is a claim. Verify it.

The added-line set matters twice: it decides which findings can be diff-anchored, and it exposes extractions. A security fix that also moves unrelated files is a rollback hazard. Treat the move as a separate claim.

### 5.2 Place the change on the map

> *What this section is for:* connect each changed surface to an owner and a boundary.

For each changed entry point or file:

- name the bounded context and the subdomain it serves;
- mark every crossing: call, shared table, event, job, queue, import;
- for each crossing, name the contract or translation. A direct write to another context's rows is a finding candidate;
- mark surfaces that the map does not cover. A missing surface is a map gap, not automatically a defect in the change.

Separate three sets before judgment:

- code the change adds;
- code the change modifies;
- code the change relies on but does not touch.

The third set matters. A new path can bypass logic that the change never edits. That finding is outside the diff for delivery, but inside the review for evidence.

#### 5.2.1 Scope match

Count semantic effects, not directories, services, or deployables. A bounded context can contain several modules or services; one service can host several contexts.

Derive the affected contexts twice:

- from the change's stated scope: description, design, tickets, and claimed surface;
- from the code: entry points, writes, reads, events, jobs, and consumers whose code did not change.

Compare the two sets. Report:

- a context the change affects but does not name;
- a named context the change does not affect;
- a crossing with no owner, contract, translation, or compatibility evidence.

A multi-context change is a signal, not a finding. Flag a specific defect: a bypassed translation, a duplicated rule, an incompatible consumer, or an unsafe intermediate state.

Require evidence proportionate to risk: a contract test, shared-kernel consultation, or a rollout and rollback plan.

If local changes repeatedly need coordinated edits, review the boundary, not the PR count. This follows the relationship checks in `strategic-ddd-outline.md` §3.3.

### 5.3 Probe defect shapes

> *What this section is for:* two scans that find different defects. Run both.

#### 5.3.1 Unowned and duplicated domain logic

Search the changed surface for:

- business rules in a layer that owns no model: controllers, handlers, jobs, scripts, templates, migrations;
- copied rules: a second implementation of pricing, eligibility, entitlement, state transition, retention, or notification logic;
- two writers of one state, with different rules;
- a domain term used with a different meaning on each side of a call.

For each item, name the owning context. If no context owns it, record a finding. If a context owns the rule but the change copied it, record a duplicate finding and cite both implementations.

#### 5.3.2 Invariant enforcement

For each invariant that the changed surface touches:

- state the atomic condition that must hold at commit;
- enumerate every writer of the underlying rows. Include writers outside the change: other controllers, jobs, imports, admin tools, migrations, external integrations, direct SQL;
- find the enforcement: unique constraint, check constraint, row lock, transaction boundary, row-count check, application guard, or none;
- compare lock order across paths when more than one path writes the same rows.

A check-then-write with no schema constraint is a suspect. A writer outside the change boundary is a bypass unless the same enforcement covers it. A plain index is not a unique constraint.

#### 5.3.3 Shape marks

Use the shape-mark method listed in `reverse-engineering-guideline.md` §5.1, **Shape marks**. It defines the anti-shapes that we want to 
not let pass through our sieve. 

For any hit, record the shape name in the `Shape mark` field. Use the `Evidence` and `Confidence` fields for its path, source, and confidence.

### 5.4 Trace the data lifecycle

> *What this section is for:* find the gaps that the diff cannot show.

Construct a sequence diagram for every process added/changed with the PR, e2e. Spawn one sub agent per each process to drill into it deep.

A lifecycle gap is often invisible in the diff. State each hop with a source.

Check every diagram with the checker. Check that:

- every participant appears;
- the text is legible;
- labels match the code terms.
- everything renders


### 5.5 Reconcile with the map

> *What this section is for:* compare two independent lists without hiding the gaps.

List every map finding that touches the changed surface, plus every review finding. Map both directions:

- **covered**: both lists contain it;
- **partial**: same evidence, different claim;
- **one-sided**: only one list contains it.

Report coverage, not agreement. A review that reports only matches hides the gaps. For every one-sided item, state whether the change created it, exposed it, or left it untouched.

Also record **map corrections**: claims in the map that the code disproves. Use `path:line` and a short quote. A correction is a first-class artifact, not a footnote.

### 5.6 Build the findings ledger

> *What this section is for:* one claim, one evidence chain, one delivery decision.

Use one table or one section per finding with these fields:

| Field | Content |
|---|---|
| ID | stable short identifier |
| Claim | one sentence |
| Evidence | `path:line` plus a quoted line, symbol, or schema object |
| Provenance | `PRE-EXISTING`, `NEW`, or `MODIFIED` |
| Boundary | context and subdomain |
| Contexts affected | conditional: claimed and actual context set when the change crosses contexts or the claimed scope differs |
| Shape mark | optional: shape name from the stack surface |
| Confidence | observed or inferred |
| Delivery | inline or standalone |

Rules:

- no severity theatre; order by impact when you present;
- separate observed behavior from inference;
- keep a corrections appendix for claims that failed a re-read;
- drop a claim that cannot cite code, schema, test, or runtime evidence.

### 5.7 Human checkpoint

> *What this section is for:* confirm the delivery before anything is posted.

Present the shortlist: ID, anchor, one-line claim. No full detail.

Ask for the set, the grouping, the language, and inline versus consolidated delivery. Post only after confirmation. A finding that is true but not requested stays in the ledger.

### 5.8 Deliver the review

> *What this section is for:* put each finding where a reader can act on it.

- Inline comments only on added or context lines inside a hunk of the current head diff. Re-derive each line at posting time.
- Put each finding that is not inline in its own standalone comment. Group only the shortlist by theme.
- Read existing threads first. Skip items already fixed or discussed.
- Each note: headline, evidence, and a standing line: `_In this change:_` when the change created or modified the surface; `_Outside this change:_` when the surface is pre-existing.
- Add the machine-generated notice and the human contact when workspace policy requires it.
- Verify the post. Some review APIs return a null line; re-read the comment at the current head before you trust the anchor.

---

## 6. Fail-fast and stop conditions

> *What this section is for:* conditions that must stop the review, and conditions that only change the path.

| Condition | Action |
|---|---|
| No map resolves | Stop. Report every searched path. |
| An explicit map path is missing | Stop. Report the exact path. |
| A required section is missing without an explicit absence mark | Stop. Report the file and the section. |
| Base or head cannot be pinned | Stop. Report the unresolved ref. |
| The head moved during review | Re-pin. Re-derive anchors. Do not post stale line numbers. |
| Code contradicts the map | Continue. Record the correction. Code is evidence; the map is a hypothesis. |
| The forge CLI or API is unavailable | Continue with local refs. Deliver comments to the operator for posting. |
| The operator has not confirmed the shortlist | Do not post. Keep the ledger. |

---

## 7. Heuristics and pitfalls

> *What this section is for:* known misapplications to check at every review gate.

| Trap | Why it hurts | Fix |
|---|---|---|
| Reviewing the whole system | The change gets lost in a general audit | Bound the review by the diff; use the map for context only |
| Trusting the map over the code | A stale map gives false confidence | Re-read every cited line; record corrections |
| Treating a service or module name as a boundary | Layout is not a model | Apply the boundary tests from the reverse-engineering guideline |
| Running the target code without authorization | Changes state and may be unsafe | Use read-only checks; ask before execution |

---

## 8. Artifacts produced

> *What this section is for:* what the review leaves behind, and what later work consumes.

- `review-findings.md` — the findings ledger, one evidence chain per finding. Include the shape marks recorded during the review.
- `review-diagrams/` — optional: diagram sources, rendered checks, and problem marks.
- `review-comments/` — inline review payloads and standalone comment bodies.
- `map-corrections.md` — claims in the map that the code disproves.
- A reconciliation table: covered, partial, and one-sided items in both directions.

Return the artifact paths and the review status. Do not write into the checkout. Do not overwrite the input map.

---

## 9. References

- `strategic-ddd-outline.md` — boundary properties and context-mapping patterns.
- `reverse-engineering-guideline.md` — how the input map is produced; §5.1, **Shape marks**, is the shared shape-mark method; and the rule-change trace.
- `shape-examples/<stack>/` — one file per shape: question, evidence cue, anti/positive pair. The index selects the surface for the project's stack.
- `transition-planning.md` — what to do with findings that need an architectural change.
- `ddd-index.md` — entry-point index.
