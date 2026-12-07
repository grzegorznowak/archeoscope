# Reverse-Engineering Guideline — Map the Current System

> Use the existing codebase, available records, and targeted follow-up to discover the system’s domain and model boundaries.

---

## 1. Purpose

Goal — a single, evidence-based **as-is** picture of the system:

1. Produce an accurate **as-is** map: subdomains, real bounded contexts, and their integrations.
2. Validate proposed boundaries with evidence (rule-change traces).
3. Produce the artifacts that let a later decision determine whether and how to improve.

This guide stops at discovery. Improvement planning is separate. Start with evidence that already exists; ask people to fill specific gaps when needed.

## 2. Core principles

> *What this section is for:* the non-negotiable rules that govern the whole method — read once, then apply.

- **Map problem space and solution space separately, then cross-link them:** business → subdomain map; software → bounded-context map.
- **Start from available evidence.** Use code as the primary source for implemented behavior. Add documents, tickets, or other sources as available. A workshop is not a prerequisite.
- **Keep observations separate from inferences.** Code can show what it implements, not why the business needs it or how people work outside it. Check candidate boundaries against language and rules first, then against ownership evidence.
- **Evidence over labels.** Never force a mapping pattern; mark tangled or uncertain regions.
- **As-is only.** This guide stops at discovery. Do not mix in target-state planning; that is the improvement phase's job.

## 3. The engagement at a glance

> *What this section is for:* how to turn evidence from an existing system into an as-is domain model, without waiting for a workshop.

```mermaid
sequenceDiagram
    participant An as Analyst
    participant C as Existing codebase
    participant D as Existing documentation
    participant T as Tickets and incidents
    participant O as Operator (business insight)
    participant B as Evidence board and maps

    An->>An: Select a workflow and a normal or exceptional case
    loop Select the next useful source for this case
        alt Existing codebase - primary evidence for implemented behavior
            An->>C: Trace behavior through entry points, rules and state changes
            C-->>An: Implemented actions, outcomes, terms and dependencies
        else Existing documentation
            An->>D: Read workflows, glossaries and runbooks
            D-->>An: Documented rules, terms and manual handoffs
        else Tickets and incidents
            An->>T: Read defects, requests and incident records
            T-->>An: Reported behavior, exceptions and requested changes
        end
        An->>B: Record events, actions, rules and unknowns with source links
    end
    An->>B: Draft the glossary, subdomain map and as-is context map
    opt A material gap remains and the operator is available
        An->>O: facilitate EventStorming (model = master)
        O-->>An: business insight - events, exceptions, rationale
        An->>B: record timeline and hotspots
    end
    An->>B: Cross-link the maps and test boundaries with a rule-change trace
```

The sources are interchangeable entry points, not phases. A ticket or document can point to the first case; trace it in code where possible. Add other sources when they help answer a question. If a source is unavailable, record what you cannot verify.

---

## 4. Discovery phases

> *What this section is for:* what to extract from each source and how to turn it into candidate models.

### 4.1 Collect evidence around a case

Pick a concrete case from a code path, test, document, or ticket. Add an exception when it helps expose a rule or handoff. Use one evidence board (a timeline or table) so each source contributes to the same case.

| Source | What to extract | What to check |
|---|---|---|
| **Existing codebase** | Entry points, actions, rules, state changes, emitted events, and dependencies | Which paths are reachable? Static code alone does not prove a path runs in production. |
| **Existing documentation** | Workflow steps, vocabulary, policies, and manual handoffs | Is the document current? Does it describe actual practice or intended behavior? |
| **Tickets and incidents** | Business requests, exceptions, reported failures, and past decisions | Does the ticket describe observed behavior or a requested change? Did the change ship? |

For each item, record the **actor, action, rule, outcome or handoff**, and link to its evidence (for example, a file and symbol at a revision, document section, or ticket ID). Mark what is implemented, documented or reported, and what you inferred. A business event such as *Order accepted* can be inferred from a state change even if the code emits no event. Keep observed and inferred claims separate.

Group related **business responsibilities**, not packages, into a draft subdomain map. If the record leaves an important rule, term, or manual step unclear, take that question to the operator — the person who knows the business process. If a conversation does not resolve it, run a focused, time-boxed EventStorming session with the operator at the center: the model acts as EventStorming master (facilitating the timeline, asking targeted questions, capturing events and hotspots) and the operator supplies the business insight (events, exceptions, handoffs, rationale). Record what the operator reports separately from implemented behavior. Skip the session when traces or a few targeted questions suffice; leave unresolved items marked as such.

### 4.2 Code tracing — the structural map

Follow the case from an API, screen, consumer, or job through the code that makes decisions and writes state. Use tests, schema constraints, and transaction boundaries to check which rules are enforced together.

```mermaid
sequenceDiagram
    participant An as Analyst
    participant G as Repos and packages
    participant D as Database schemas
    participant P as Deploy and runtime
    participant O as Owners (teams)

    An->>G: read modules, namespaces, import graph
    An->>D: list writers per table, transaction scope
    An->>P: deployment units, queues, jobs
    An->>O: who owns each slice?
    G-->>An: package layout
    D-->>An: shared tables, write coupling
    P-->>An: runtime dependencies
    An->>An: separate layout from runtime coupling
    An->>An: mark high-coupling clusters and seams
```

Separate package layout from runtime coupling. For example, two services that write the same rows can depend on each other even if their packages never import each other.

If several objects must preserve a business rule in one consistent update, look for the entry point that controls that update. For example, if lines can change only through an order and each change must keep its total valid, the order is a candidate **aggregate root**. A transaction, table, or object graph alone is not an aggregate. Record aggregate candidates as tactical details inside a context, not as context boundaries.

### 4.3 Language analysis at the seams

```mermaid
sequenceDiagram
    participant An as Analyst
    participant S as Sources (tickets, screens, tests, APIs)
    participant Gl as Glossary

    An->>S: collect terms for business concepts, actions and outcomes
    An->>Gl: record meanings, rules and source links
    An->>An: compare identity, lifecycle and rules across workflows
    alt Same term has different meanings or rules
        An->>An: test for a bounded context boundary
    else Same meaning or apparent synonyms
        An->>An: test whether the uses share a model
    end
```

This is a **candidate Ubiquitous Language**. Retain terms with evidence of shared use; mark code-only names and conflicting meanings until you can check them. Look for a coherent language and rules on each side of a candidate boundary, not just a change of names.

---

## 5. As-is context map and pattern recognition

> *What this section is for:* how to draw the current-state map of contexts and integrations, name the patterns you find, or mark a region that holds no model.

### 5.1 Test a candidate boundary

> *What this section is for:* how to confirm, split, or merge a candidate boundary, using the properties in `strategic-ddd-outline.md` Section 2.5.

Run the tests in order. Only identity decides the seam. Purpose and autonomy add findings; they do not move the boundary. Translation always runs, including after a governance finding. A candidate that remains uncertain does not disappear: it stays on the map as a named hypothesis.

```mermaid
sequenceDiagram
    participant An as Analyst
    participant E as Evidence (code, tickets, documents)
    participant C as Candidate boundary
    participant M as Context map

    An->>C: list terms and invariants
    An->>E: attach a source to each term and rule
    alt a term or rule has two meanings
        An->>M: split at that seam, retest both sides
    else one language and one rule set
        An->>C: state the purpose as one outcome
        opt two outcomes joined by AND
            An->>M: record a drift risk
        end
        An->>E: check decision rights
        opt two owners or no owner
            An->>M: record a governance finding
        end
        An->>C: check what must be translated at the edges
        alt translation is required
            An->>M: record the boundary and its relationships
        else nothing needs translation
            An->>M: propose a merge
        end
        Note over An,M: unsettled evidence stays a named hypothesis
    end
```

A region with no coherent language and no invariant of its own is not an unsettled candidate. Record it as a region with no model (Section 5.3); test candidate boundaries only at its edges.

| Test | Evidence to collect | Record on the map |
|---|---|---|
| Identity | Glossary terms with a source; conflicting definitions | Which terms split, and where |
| Purpose | A one-sentence purpose from tickets or documents | The outcome statement, and a drift risk if there are two |
| Autonomy | Approvers, decision records, operator testimony | The owner of each boundary, or the governance gap |
| Translation | ACLs, mapping code, duplicated schema, contracts | What crosses the boundary and how |
| Change trace | One rule change: which code, tests, schema, contracts, and releases must move | Local, documented crossing, silent dependency, or inconclusive |

The change trace (Section 7) is the dynamic check: it walks one rule change through the system. Run it after the static tests and record the result as supporting evidence, not proof.

### 5.2 Draw the map and recognize patterns

Propose boundaries where **language and rules cohere**, and confirm each with the tests in Section 5.1. Transaction scope is not a boundary test: several contexts can change data in one transaction, and one context can span several transactions. Read it only as evidence of write coupling. For every integration, record the contract owner, upstream/downstream direction, mechanism, and whether it is a dependency or plain data flow. Then recognize patterns:

```mermaid
sequenceDiagram
    participant An as Analyst
    participant I as Integration under review
    participant M as Context Map

    Note over An,I: for each relationship between contexts
    An->>I: does a translation layer protect local rules?
    alt yes - translation layer
        An->>M: Anticorruption Layer
    else no - no translation layer
        An->>I: jointly governed shared code with compatibility tests?
        alt yes
            An->>M: Shared Kernel
        else no
            An->>I: stable public contract served to many consumers?
            alt yes
                An->>M: Open Host Service
            else no
                An->>I: standard interchange format decouples?
                alt yes
                    An->>M: Published Language
                else no
                    An->>I: downstream copies upstream model verbatim?
                    alt yes
                        An->>M: Conformist
                    else no
                        An->>I: independent evolution, accept duplication?
                        alt yes
                            An->>M: Separate Ways
                        else
                            An->>M: describe factually, mark uncertain/tangled
                        end
                    end
                end
            end
        end
    end
```

Compressed checklist:

| Evidence in the code or organization | Pattern |
|---|---|
| Translation layer protecting local rules | Anticorruption Layer |
| Jointly governed shared code + compatibility tests | Shared Kernel |
| Stable public contract, many consumers | Open Host Service |
| Standard interchange format between contexts | Published Language |
| Team copies upstream model verbatim | Conformist |
| Downstream requirements shape upstream planning | Customer/Supplier |
| Two teams coordinate releases by agreement | Partnership |
| No integration, deliberate duplication | Separate Ways |
| Tangled dependencies and no coherent language | Big Ball of Mud (Section 5.3) — mark the perimeter, do not draw as a context |

Patterns combine. Open Host Service usually appears with Published Language. An Anticorruption Layer sits on the downstream side of a Conformist or Customer/Supplier relationship. Record the relationship and the mechanism separately.

A common utility library or an ungoverned shared schema is **not** a Shared Kernel. Do not force labels: if no pattern matches, describe the relationship factually and mark it uncertain.

### 5.3 A region with no model

Use the indications below for a region that holds business logic but no model — a Big Ball of Mud region (`strategic-ddd-outline.md` §3.3). They are different cuts of the same failure, ordered from language to structure, data, behaviour, and history. A region usually shows several. Collect evidence from more than one family before you record the finding. One indication is a hypothesis; the last two corroborate what the others suggest.

| Indication | Evidence to collect | Why it blocks the logic | Do not confuse with |
|---|---|---|---|
| **One name, several meanings** | A type or field means different things by caller flag or discriminator; nullable columns co-vary. | The invariant has no single reading. | Separate models reuse a word and translate; here one artifact serves several meanings. |
| **Boundary bypass** | Callers import a module's internal types or call its rule code directly. | No module can enforce or change its rules alone. | Orchestration across published interfaces — bypass is about skipping the interface, not about depending on the module. |
| **Cycles across modules** | A strongly connected import component spans nominal module boundaries. | One rule change can reach every module in the cycle. | A cycle inside one cohesive module; bypass is about callers, this is about structure. |
| **Competing writers** | Several services, jobs, or scripts write one record, each with different validation. | No writer can guarantee that the record meets the rule. | One write path with many readers; one enforced write contract. |
| **No authoritative source** | Several stores hold the same fact; reconciliation scripts choose a winner. | Decisions use different facts, depending on where they read. | A projection with a declared source and consistency rule. |
| **One column, several lifecycles** | A status column takes value sets and transitions that depend on a type or a writer. | The schema cannot express the legal transitions. | One state machine with documented transitions. Term meaning is a different cut. |
| **Rule copies disagree** | The same threshold, status list, or predicate appears in several entry points with different values. | The outcome depends on the entry point. | Explicit, tested variation by market or channel. Competing writers share a record; this row shares a decision. |
| **Hidden runtime order** | Swapping two nominally independent jobs leaves records in an invalid state. | Correctness depends on timing that neither job controls. | Explicit orchestration with recovery and retry. |
| **Shared mutable state** | Global flags, singletons, or caches change domain decisions after unrelated work. | The same input can produce a different decision. | Immutable configuration; state with one accountable owner. |
| **Repeated change coupling** | Narrow policy commits repeatedly touch the same unrelated modules. | Change cost tracks the number of copies, not the rule's size. | Mechanical changes and planned rollouts; one commit proves nothing. |
| **Unrelated workflows regress** | Incident records pair a symptom in one module with a root cause in another. | Impact cannot be scoped; every release is a global bet. | A shared infrastructure failure explains the pair. |

**Handling.**

- Mark the perimeter on the map as a warning region. Never draw it as a bounded context or as a model-sharing relationship: it holds no model to protect.
- The identity test compares two sides. Inside this region, one artifact can carry several meanings, so there are no two sides to compare. Record where the meanings divide; that is the future seam, to be confirmed at the edges.
- Name what it holds: the subdomains whose rules live inside it, and the manual work it forces (Section 6).
- State the confidence. These indications support the finding; they do not prove it.

---

## 6. Cross-link and classify

> *What this section is for:* link business responsibilities to the parts of the system that support them, and record known subdomain classifications.

Build the **context ↔ subdomain matrix**: which context implements which subdomain.

- **Overlaps** — two contexts implementing one subdomain: possible duplication or a boundary error.
- **Gaps** — subdomains without software support: manual work or missing features.
- **Manual work** — bridging contexts; a candidate for the improvement phase.
- **Trapped logic** — a subdomain whose rules live inside a region with no model (Section 5.3): not a gap (software exists) and not a context (no model applies). Record it for the improvement phase.

Record each subdomain’s current **core / supporting / generic** classification when business evidence supports it (see the outline, Section 3.2). A large or complex code area is not necessarily core. If the business strategy is unclear, leave the classification open.

---

## 7. Validation — trace a rule change

Purpose: test each proposed boundary by tracing one concrete rule change end-to-end. For each trace, state the current and desired behavior, name who decides the rule and who implements it, and record what changes versus what stays stable. Mark observed evidence separately from predictions — a clean trace **supports** a boundary; it does not prove it.

### 7.1 Happy path — one boundary crossing

```mermaid
sequenceDiagram
    participant SW as Stakeholder
    participant OA as Context A owner (Sales)
    participant OB as Context B owner (Fulfillment)
    participant CT as Contract owner
    participant EV as Event transport

    SW->>OA: workshop: proposed rule "Order closes at dispatch"
    OA-->>SW: in our model Order closes at acceptance
    SW->>OB: does the rule already hold in your model?
    OB-->>SW: yes - we already close at dispatch
    OB->>CT: we own the dispatch rule, documented interchange format
    CT->>EV: dispatch outcomes published under our contract
    EV->>OA: inbound delivery events arrive
    OA->>OA: translate inbound terms in an Anticorruption Layer
    OA-->>SW: change affects only how Sales learns about dispatch
    SW->>SW: decision: extend sales model, fulfillment unchanged
```

Read: the rule crossed exactly one boundary; Fulfillment stayed stable; the only change lands in Sales. This **supports** the proposed Sales ↔ Fulfillment boundary. It does not prove the whole map — run several traces.

### 7.2 Failure case — hidden dependency

```mermaid
sequenceDiagram
    participant Ar as Analyst
    participant S1 as Service A
    participant S2 as Service B
    participant DB as Shared table

    Note over Ar,DB: failure case: unexpected dependency
    Ar->>S1: trace rule change R through service A
    Ar->>S2: trace same change R through service B
    S1->>DB: writes the rows R depends on
    S2->>DB: also writes the rows R depends on
    Ar->>Ar: first unexpected dependency surfaced
    Ar->>Ar: does it recur across other traces?
    alt recurs in several traces - structural coupling
        Ar->>Ar: distinguish required business coordination from accidental technical coupling
        Ar->>Ar: redraw the boundary only if the coupling is accidental
    else isolated occurrence
        Ar->>Ar: document as an accepted integration point
    end
```

Read: a shared table made both services appear bound to the rule. If the coupling is accidental technical coupling, consider carving a seam in the improvement phase. If it is required business coordination, keep the boundary and make the integration explicit — do not redraw the map just because messages flow.

### 7.3 Results checklist

- What changed: local rules and tests, contracts and their owners, transaction boundaries, release coordination.
- What stayed stable: recorded as evidence, separate from prediction.
- Which map did the trace stress: the context map (missing/misdirected dependencies), the subdomain map (missing/misplaced responsibility — check with business experts), or the context ↔ subdomain matrix.

---

## 8. Heuristics and pitfalls

> *What this section is for:* a checkable list of known misapplications — consult it at every review gate.

| Trap | Why it hurts | Fix |
|---|---|---|
| Waiting for a workshop | Delays collection of evidence that already exists | Start with a case from code, docs, or tickets and use expert input for gaps |
| Treating services as contexts | A service is not proof of a model | Verify with language and rules |
| Treating teams as contexts | Teams may own several contexts | Verify with model coherence |
| Shared tables between services | Hidden coupling | Mark in the map; flag for the improvement phase |
| Treating a monolith as a mud region | Size, age, or one deployment is not a finding | Require indications from several families (Section 5.3) |
| Labeling a utility/shared schema "Shared Kernel" | No joint change control | Reclassify as infrastructure |
| Rewriting to fix architecture | High risk, loses business knowledge | Record the seam for the improvement phase |
| Forcing a pattern label on an integration | False confidence in the map | Describe factually, mark uncertain |

---

## 9. Artifacts produced

> *What this section is for:* what the method produces, and which artifacts feed the improvement phase.

- **Evidence board** with cases, sources, and open questions
- Draft **subdomain map** (business responsibilities, as-is)
- **Structural map** (modules, coupling, ownership, transactions)
- **Candidate Ubiquitous Language glossary** with terms and meanings by context
- **As-is context map** with relationships, confidence levels, and any region with no model marked as a perimeter
- **Context ↔ subdomain matrix** (overlaps, gaps, manual work)
- **Subdomain classification** where strategy is known; **aggregate candidates** where code and rules support them

---

## 10. References

- `strategic-ddd-outline.md` in this folder.
- Eric Evans, *Domain-Driven Design* (2003), Part IV, ch. 14 (Model Integrity / Context Mapping).
- Vaughn Vernon, *Implementing Domain-Driven Design* (2013), ch. 2–4.
- Alberto Brandolini, Big Picture EventStorming (eventstorming.com).
- Hofer & Schwentner, *Domain Storytelling* (Vernon Signature Series).
- Martin Fowler, *Bounded Context* (martinfowler.com).
