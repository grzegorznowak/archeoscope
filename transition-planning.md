# Transition Planning — From As-Is to Target State

> Scope: this document is **only** about improving a system after you understand its current state. It is deliberately separate from discovery, because discovery (as-is) and change (target) are different activities — mixing them corrupts both.

---

## 1. When to use this

Load this document **only after** reverse-engineering has produced:

- the as-is **context map**;
- the **candidate Ubiquitous Language glossary**;
- the **subdomain map**;
- the **context ↔ subdomain matrix**;
- the **investment classification** (core / supporting / generic).

If your goal is understanding the current state — not changing it — do not load this document.

## 2. Inputs (from reverse-engineering-guideline.md)

> *What this section is for:* the preconditions — do not start until these evidence-backed artifacts exist.

The reverse-engineering guideline (Section 9) produces the raw material:

- **As-is context map** with relationships and confidence levels.
- **Candidate Ubiquitous Language glossary** with terms and meanings by context.
- **Subdomain map** with a core / supporting / generic classification where strategy is known.
- **Context ↔ subdomain matrix** showing overlaps, gaps, and manual work.
- **Evidence board and structural map** behind each boundary decision.

Do not start until these exist and are evidence-backed. Where a classification is unknown, record it as unknown, and defer any decision that depends on it. If the artifacts are missing, return to the reverse-engineering guideline first.

## 3. Core idea

> *What this section is for:* the one mental model that keeps target separate from as-is.

The **target state** is a hypothesis about where the system should go — not a description of what exists. It is kept strictly separate from the as-is map. The **gap** between the two maps is the actual work.

Rationale: if you merge target into as-is, you rationalize what you already have ("our services are our contexts") and lose the independent reference frame that discovery was built on.

## 4. The treatments

> *What this section is for:* the decision vocabulary that maps every gap to one action.

For each gap between as-is and target, choose exactly one:

| Treatment | Meaning | When |
|---|---|---|
| **Preserve** | Keep the current shape; formalize it | The boundary is already right — document it, name it, protect its language |
| **Protect** | Keep the shape; add a missing guard | The boundary is right but vulnerable — e.g., it talks to a legacy system with no Anticorruption Layer |
| **Change** | Redraw or create a boundary | The boundary is wrong, or a region has none — carving happens here |

This trio is what keeps the transition **incremental instead of binary**. You are not flipping from monolith to microservices; you are walking each boundary and deciding preserve / protect / change case by case.

### 4.1 Deriving the target map

> *What this section is for:* where target boundaries come from — the method this document's later steps assume.

Propose a target boundary where one language and one rule set hold on each side. Apply the identity and translation tests (`strategic-ddd-outline.md` §2.5; `reverse-engineering-guideline.md` §5.1): a seam with nothing to translate is a merge candidate, not a boundary.

Then rank the candidate seams against the evidence:

- **Matrix**: low cross-boundary coupling and high internal cohesion in the context ↔ subdomain matrix (guideline §6).
- **Ownership and change sets**: teams and change history already cluster at the seam (guideline §4.2).

These checks rank a seam; they do not define it. Prefer the sparser cut (the "sparse dependency cut" in the diagram in Section 5): count the dependencies that cross the boundary and favour cuts where crossing data is already contract- or event-mediated. Before you commit, validate the candidate with a rule-change trace (guideline §7).

## 5. The transition sequence

> *What this section is for:* the safe order of extraction, shown as an interaction.

```mermaid
sequenceDiagram
    participant L as Legacy Monolith
    participant A as Anticorruption Layer
    participant N as New Context
    participant T as Target Model

    Note over L,N: Step 1 - carve the seam at a sparse dependency cut
    N->>A: call legacy behavior
    A->>L: translate to legacy protocol
    L-->>A: legacy response
    A-->>N: protected, local-form data

    Note over N,T: Step 2 - migrate one bounded slice at a time
    N->>T: own model, evolves freely
    T->>A: subscribe to legacy events
    A->>N: notify relevant changes

    Note over A,T: the system stays green during extraction
```

## 6. Operational rules

> *What this section is for:* the rules that make the sequence safe; all other decisions follow from them.

1. **ACL first, extraction second.** Before pulling a new context out of a monolith, put an Anticorruption Layer at the seam. The new context evolves against a *translation*, not against the legacy model — so legacy rules cannot drag the new model around. For a region with no model (guideline §5.3), the perimeter is the seam: freeze new dependencies on its internals and translate at that edge.
2. **One bounded slice at a time.** Each slice is extracted, tested, and released while the rest keeps working. No big-bang cut.
3. **Reshape teams last.** Change team structure deliberately (Inverse Conway) only once the contexts are visible and validated.

## 7. Heuristics and pitfalls

> *What this section is for:* a checkable list of transition-specific failure modes.

| Trap | Why it hurts | Fix |
|---|---|---|
| Rewriting to "fix" architecture | High risk, loses business knowledge | Incremental extraction through seams |
| Redrawing boundaries because messages flow | Confuses required coordination with accidental coupling | Reuse the rule-change trace; only redraw when coupling is accidental |
| Treating the target as a final blueprint | It is a hypothesis; validation refines it | Refine after each extracted slice |
| Forcing a context-map pattern on an integration | False confidence | Describe factually, mark uncertain |
| Planning extraction before the ACL exists | New context inherits legacy constraints | Build the ACL first (ACL before extraction) |

## 8. Exit criteria

> *What this section is for:* the definition of done — how you know the plan is ready to execute.

- Every as-is ↔ target gap has a recorded treatment (preserve / protect / change).
- Each "change" gap has a seam identified and an ACL planned first.
- Every target context holds one language and one rule set; no term and no invariant has two meanings inside it.
- Every target boundary has something to translate across it. Where nothing does, the plan proposes a merge or records the governance reason (`strategic-ddd-outline.md` §2.5).
- The target context map is consistent with the investment classification (§2).
- The transition plan is sequenced: one slice at a time, system green after each step.

## 9. References

- `reverse-engineering-guideline.md` — how to produce the as-is inputs.
- `strategic-ddd-outline.md` — pattern definitions (Section 3.3) and subdomain classification (Section 3.2).
