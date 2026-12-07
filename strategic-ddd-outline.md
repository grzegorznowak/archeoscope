# Strategic Domain-Driven Design — Outline

> What strategic DDD is, and why it works, explained from an epistemic (knowledge) and an operational (practice) perspective.

## Purpose

This document defines the concepts behind strategic Domain-Driven Design — its complementary dimensions (how it relates to *knowledge* and how it guides *action*) and the load-bearing core every other DDD practice depends on. It is self-contained; no notebook or prior memory is assumed when using it.

---

## 1. What strategic DDD is

Domain-Driven Design (DDD) is an approach to software development in which the **domain model** — a deliberately simplified representation of the business — is the organizing principle of the code. DDD splits into a strategic and a tactical level:

| Level | Scope | Tools |
|---|---|---|
| **Strategic** | Large-scale structure: where models live, how they relate, where to invest | Bounded Contexts, Ubiquitous Language, Context Mapping, Subdomains, Distillation |
| **Tactical** | Model-building *inside* one boundary | Entities, Value Objects, Aggregates, Repositories, Services, Domain Events |

Strategic DDD is the **architecture of meaning**: it decides where each model applies, what each model means, how models integrate, and which model deserves the company's best effort. Tactical DDD then builds each model.

Strategic DDD is not a technology, a framework, or a microservices template. It is a set of thinking tools for managing **large-scale complexity** — where the hard problem is not writing code but keeping many different models of the same business coherent.

---

## 2. The epistemic dimension — DDD as a theory of knowledge

Epistemic = relating to knowledge, truth, and meaning. Strategic DDD makes strong claims about how knowledge is structured in real businesses, and these claims are why its practices exist.

### 2.1 A model is a distillation of knowledge

A model is never a faithful copy of reality. It is a **simplification chosen for a purpose**. Evans: "A model is a distillation of knowledge." The model is a tool for understanding and communication, not a photograph of the business.

Consequence: there is no single "correct" model of a business. There are only models that are useful for a given purpose.

### 2.2 Ubiquitous Language — a shared epistemic instrument

The **Ubiquitous Language** is the rigorous, shared vocabulary used by domain experts and developers in conversation, documentation, and code. It is rooted in the model.

- It is rigorous because software rejects ambiguity — a term must have one agreed meaning.
- It evolves as understanding grows; it is not a frozen glossary.
- Testing the language with domain experts tests the model itself. If language fails, the model is failing.

The language is the carrier of the model. It is the mechanism by which domain knowledge is made explicit and testable.

### 2.3 Meaning is local — the Bounded Context

The central epistemic claim of strategic DDD: **meaning is local, not global.**

The same real-world word means different things in different parts of a business. Fowler's example: "meter" means different things across an electricity utility. A drone is modeled differently for repair than for scheduling. A sales "Order" that closes at acceptance is a different model from a fulfillment "Order" that closes at dispatch.

A **Bounded Context** is the boundary inside which one model and one Ubiquitous Language apply. Outside it, terms may mean other things.

Why total unification fails: Evans states that a single unified model of a large system "will not be feasible or cost-effective." Attempting it either produces a bloated, ambiguous model or forces one part of the business to distort its vocabulary.

> Key distinction — **Subdomain** vs **Bounded Context**:
> - A **subdomain** is a cohesive slice of the *business problem space* — it exists regardless of software.
> - A **bounded context** is a *software model boundary* in the solution space — where a single model applies.
> - One bounded context per subdomain is a **heuristic, not a rule**. Neither a service nor a team proves a context exists.

The pairing can also go the other way. One context may implement several subdomains. One subdomain may be split across several contexts. What holds a context together is its model and its language, not its scope in the business.

### 2.4 The model boundary is epistemic, not technological

A bounded context is not defined by a deployment unit, a repository, or a team — those often *align* with contexts, but they do not define them. A context is defined by **where a model and its language are coherent and self-consistent**. Find the language, find the boundaries.

### 2.5 What makes a boundary whole

Language coherence marks a seam. It does not say how wide the context is. Identity, purpose and autonomy complete the definition:

**Identity.** One model, one language. Each business term has one meaning and each invariant reads as one policy. A term with two meanings is a seam, not a defect to be argued away.

**Purpose.** One outcome. A context produces one result for the business. Two outcomes joined by "and" predict that two contexts share a name; they do not prove it.

**Autonomy.** One owner with decision rights. The owner can change the model without negotiation. Shared ownership removes the benefit of the boundary. An unowned region can still hold one model; it lacks governance, not existence.

Identity sets the extent. **The language and its rules steer the size of the context; size is not a design input.** Purpose and autonomy do not move a seam — they test whether the extent can hold.

- **Purpose is a drift check.** Two outcomes on one language predict that the language will diverge. Record it as a risk; split only when the rules already differ.
- **Autonomy is a governance check.** An unowned region has no one to keep the boundary current. Two owners cannot change the model without negotiation. Record that as an organizational finding, not as a different as-is boundary.

Consequences:

- **Too large** — identity breaks first: competing definitions, a glossary that no single person uses in full, changes that force unrelated changes. A purpose failure usually appears earlier.
- **Too small** — identity breaks first: no invariants of its own, a language that is a subset of a neighbour's, rules that only pass through to a neighbour.

**A boundary is real when crossing it costs translation.** If nothing must be mapped, the two sides share a model, so propose a merge. Keep them apart only as a recorded governance decision: Separate Ways, or Conformist where the downstream cannot change the shared model. This is why context mapping tests a boundary rather than documenting it afterwards.

Size is not measured by code volume, entity count, service count, screen count, or headcount. A context is not a module, a service, a deployment unit, or a team (Section 2.4).

---

## 3. The operational dimension — how strategic DDD guides action

> *What this section is for:* the concrete decisions and structures strategic DDD produces in practice.

### 3.1 Bounded Contexts as the primary structural unit

In practice, bounded contexts become the macro-structure of the system and the organization:

- Each context owns a self-consistent model.
- Each context has an explicit **Ubiquitous Language** and takes its name from that language.
- One team owns each context and can change its own model without negotiation, except where a Shared Kernel or a published contract creates a joint obligation. Shared ownership across teams weakens the boundary.
- Contexts are integrated through explicit, documented relationships (Section 3.3), never through silent sharing.

### 3.2 Subdomains as an investment strategy

Subdomains classify *business* problems and tell you where to spend effort:

| Type | Definition | Investment guidance |
|---|---|---|
| **Core Domain** | The part of the business that is **strategically distinctive** — the competitive differentiator | Deepest modeling, best talent, custom-built in-house |
| **Supporting Subdomain** | Organization-specific and necessary, but not differentiating | Custom-built, lean investment |
| **Generic Subdomain** | An industry-solved problem; a standard solution fits | Buy off-the-shelf or use a standard solution |

Critical nuances:

- "Core" means *strategically distinctive for this organization*, not merely essential. Supporting and generic work can be essential too.
- The categories **guide investment; they do not dictate build-vs-buy** as a mechanical rule.
- Category boundaries **shift with business strategy** — what is generic today can become core tomorrow.

Evans' distillation principle, in paraphrase: keep the core small, apply top talent to it, and justify investment in every other part by how it supports the distilled core.

### 3.3 Context Mapping — governing integration

The **Context Map** is the diagram of all bounded contexts and their relationships. It is living documentation of where the language changes and who translates across each change.

The context-mapping vocabulary (Evans' patterns, plus Big Ball of Mud):

| Pattern | Meaning | Typical use |
|---|---|---|
| **Anticorruption Layer (ACL)** | A translation facade that protects a downstream model and its language from an upstream model you do not control, or one that does not fit your model | Integrating legacy or third-party systems |
| **Shared Kernel** | A small, jointly-owned slice of model/code shared between contexts, under joint change control | Two contexts with a genuinely shared, stable concept |
| **Customer/Supplier** | Downstream needs shape upstream planning; the contract is negotiated, and verification is joint | Internal supplier–consumer relationships |
| **Conformist** | Downstream adopts the upstream model and language as-is, no translation | A dominant external system worth conforming to |
| **Published Language** | A documented, shared interchange language that lets each context translate at its edge | Industry standards (e.g., ISO 20022), OpenAPI contracts |
| **Open Host Service (OHS)** | Upstream exposes a public (not necessarily publicly accessible) API for many consumers | A service many consumers integrate with |
| **Separate Ways** | No integration; contexts evolve independently, accepting duplication | Where integration cost exceeds value |
| **Partnership** | Coordinated evolution between teams whose success is linked; no shared model required | Two contexts that must move together |
| **Big Ball of Mud** | A region that holds business logic but no reliable internal boundary — no term has one meaning, no invariant reads as one policy. Size, age, deployment count, and test coverage are not the property. A problem state, not a pattern. | To be identified, contained, and incrementally carved out |

### 3.4 Distillation and the Core Domain

**Distillation** is separating the essential from the peripheral — extracting the essence of the domain so that the core is visible and well-served. It focuses modeling effort where competitive advantage lives.

### 3.5 Organization and team structure

Bounded contexts map naturally to **team boundaries** (Conway's Law: systems mirror communication structures). Deliberately shaping teams to the desired architecture is the Inverse Conway Maneuver. Modern team design (e.g., Team Topologies) operationalizes this.

### 3.6 Strategic vs tactical in project flow

- Strategic decisions (boundaries, relationships, investment) **precede and frame** tactical modeling.
- Both are iterative: strategic structure is refined as tactical work reveals new insights.
- The process is continuous, not a one-off design phase.

---

## 4. The distilled core — the load-bearing ideas

> *What this section is for:* the minimum set of ideas without which it stops being strategic DDD.

Everything else in strategic DDD is supporting technique. Without these, a project is not doing strategic DDD:

1. **Model with domain experts in a shared language.** Otherwise the design mirrors code structure instead of expressing business knowledge.
2. **Make model scope explicit.** Without boundaries, the same terms and rules appear to apply everywhere even when their meanings differ.
3. **Make relationships explicit.** Without knowing who owns the contract and who translates or conforms, teams cannot manage how model changes affect each other.
4. **Distill the core.** Without deciding where distinctive business knowledge deserves extra attention, the exercise maps the system but does not guide investment.

---

## 5. Artifacts and techniques

> *What this section is for:* the recurring tools and deliverables you will produce or use.

| Artifact / technique | Purpose |
|---|---|
| Context Map | Diagram of contexts and relationships |
| Subdomain Map | Problem-space decomposition of the business |
| Ubiquitous Language glossary | Shared vocabulary, tested against the model |
| Big Picture EventStorming | Collaborative discovery of business events and boundaries (see 5.1) |
| Domain Storytelling | As-is narrative capture with domain experts |

### 5.1 EventStorming

EventStorming is a facilitated workshop in which people explore a business domain by mapping **what happens, in what order, and why**. Domain experts, frontline operators, developers, and other stakeholders build and walk through a shared visual narrative; the main result is shared understanding, including where accounts disagree.

**Mechanics.** Participants write business-significant, past-tense **events** on sticky notes and arrange them on a shared timeline (blue **commands** = intentions; small yellow **actors**; lilac **policies** = "when X happens, do Y"; green **read models** = information needed to decide; pink **external systems**; magenta **hotspots** = questions/disagreements). Variants:

| Format | Focus |
|---|---|
| **Big Picture** | Explore a business line end to end; find pivotal events, handoffs, hotspots |
| **Process Modeling** | Examine one workflow incl. exceptions, decisions, reactions |
| **Design-Level** | Model software behavior for a focused slice; make boundaries and consistency rules explicit |

**DDD outputs.** The timeline and hotspots are direct outputs. Distinct business responsibilities suggest **subdomains**; shifts in meaning or rules suggest **candidate bounded contexts** (purpose adds a drift risk, not a seam); design-level command decisions and invariants support **aggregate sketches**; agreed and disputed terms seed a **ubiquitous language**. *None of these is established by the board alone* — they are hypotheses to validate against code and evidence.

**Strengths and limits.** Cross-role discussion exposes implicit rules, exceptions, and conflicting terms. It takes scarce expert time and depends on attendance; duplicate or overly fine-grained events can bury the useful story. A workshop board cannot represent or verify code-scale behavior.

---

## 6. Sources

The knowledge in this outline is consolidated from reputable, book-held, or practitioner sources:

- Eric Evans, *Domain-Driven Design: Tackling Complexity in the Heart of Software* (Addison-Wesley, 2003) — incl. the free *DDD Reference* (domainlanguage.com).
- Vaughn Vernon, *Implementing Domain-Driven Design* (2013) and *Domain-Driven Design Distilled* (2016).
- Martin Fowler, *Bounded Context* and *Ubiquitous Language* (martinfowler.com).
- DDD community (dddcommunity.org); Microsoft Azure Architecture Center (domain analysis for microservices).
- Alberto Brandolini (EventStorming), Nick Tune / Vlad Khononov (practitioner extensions).
