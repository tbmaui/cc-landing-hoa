import { createFileRoute } from "@tanstack/react-router";
import {
  ArrowRight,
  Check,
  ClipboardCheck,
  Cloud,
  FileBarChart,
  PiggyBank,
  Plus,
  Receipt,
  ShieldCheck,
  Truck,
  Users,
  UserCheck,
} from "lucide-react";
import hero from "@/assets/hoa-hero.jpg";

const QUOTE_URL = "https://www.completecontroller.com/pricing-sign-up/";

export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: "HOA Bookkeeping Services | Complete Controller" },
      {
        name: "description",
        content:
          "Outsourced HOA bookkeeping: accurate books, assessment tracking, reserve fund visibility and board-ready reporting for homeowner associations.",
      },
      { property: "og:title", content: "HOA Bookkeeping Services | Complete Controller" },
      {
        property: "og:description",
        content: "Accurate books and board-ready reporting for homeowner associations.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: HoaPage,
});

const challenges = [
  { icon: Receipt, title: "Assessment Collection Tracking", copy: "Keeping homeowner payments organized and accurate." },
  { icon: PiggyBank, title: "Reserve Fund Visibility", copy: "Understanding available reserves and future obligations." },
  { icon: Truck, title: "Vendor Management", copy: "Managing landscaping, maintenance, security, and service providers." },
  { icon: FileBarChart, title: "Board Reporting", copy: "Preparing financial information that board members can understand." },
  { icon: ClipboardCheck, title: "Audit Preparation", copy: "Maintaining organized records year-round." },
  { icon: Users, title: "Volunteer Board Limitations", copy: "Limited time and accounting expertise among board members." },
];

const reasons = [
  { icon: UserCheck, title: "Dedicated Team", copy: "Consistent bookkeeping professionals who understand your association." },
  { icon: Cloud, title: "Powerful Technology", copy: "Secure cloud systems and document storage." },
  { icon: ShieldCheck, title: "Financial Expertise", copy: "Accurate books and board-ready reporting." },
];

const expertise = [
  "Operating Funds",
  "Reserve Funds",
  "Assessment Income",
  "Special Assessments",
  "Vendor Payments",
  "Budget vs Actual Reporting",
  "Community Maintenance Expenses",
  "Annual Audit Preparation",
  "Board Financial Reporting",
];

const faqs = [
  {
    q: "Can Complete Controller help our HOA maintain accurate financial records and reporting?",
    a: "Yes. Complete Controller provides professional bookkeeping services that help homeowner associations maintain accurate financial records, reconcile accounts, track income and expenses, and generate clear financial reports. Our goal is to provide the financial visibility HOA boards need to make informed decisions and maintain transparency within their communities.",
  },
  {
    q: "How does Complete Controller help with HOA assessments and dues tracking?",
    a: "Our team helps record and organize assessment income, homeowner payments, and other financial transactions within your bookkeeping system. By maintaining accurate records and reporting, we help boards and management teams gain better visibility into community finances and cash flow.",
  },
  {
    q: "Can Complete Controller work with our HOA management company, CPA, or auditor?",
    a: "Absolutely. We regularly collaborate with management companies, CPAs, auditors, and other financial professionals. Our bookkeeping services help ensure financial records remain organized, accurate, and CPA-ready, making year-end reviews and audits more efficient.",
  },
  {
    q: "How does Complete Controller support reserve fund and operating account management?",
    a: "We help maintain accurate bookkeeping records for both operating and reserve fund activity, providing clear reporting that helps boards understand their financial position. While we do not provide reserve studies or investment advice, we help ensure transactions are properly recorded and reported.",
  },
  {
    q: "Is Complete Controller a good fit for self-managed HOAs and volunteer boards?",
    a: "Yes. Many self-managed associations and volunteer board members choose Complete Controller to reduce administrative burdens and improve financial organization. Our cloud-based bookkeeping solutions help provide the financial support and reporting needed without requiring board members to manage day-to-day bookkeeping tasks themselves.",
  },
];

const testimonials = [
  {
    quote:
      "It was a breath of fresh air having someone understand our complex accounting needs and I finally have a high degree of confidence to step back and let Complete Controller run the show.",
    name: "Roger Lloyd",
    org: "Jackson Ross Development",
  },
  {
    quote:
      "My Bookkeeper has been absolutely fantastic, answered all my questions, and really held my hand through the process.",
    name: "Rena Clancy",
    role: "Director",
    org: "Coronado Chamber of Commerce",
  },
  {
    quote:
      "You guys were a real godsend for me. Things keep looking better and I'm so appreciative of how nice and understanding and helpful you were through everything.",
    name: "Bill Welch",
    role: "Owner/Broker",
    org: "Performance Realty",
  },
];


function QuoteButton({ variant = "accent" }: { variant?: "accent" | "outline" }) {
  const styles =
    variant === "accent"
      ? "bg-accent text-accent-foreground shadow-floating"
      : "border border-primary text-primary";
  return (
    <a
      href={QUOTE_URL}
      className={`inline-flex min-h-11 items-center justify-center gap-2 rounded-sm px-5 py-2.5 text-[0.8125rem] font-semibold transition-transform duration-150 hover:-translate-y-0.5 focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-ring ${styles}`}
    >
      Get a Free Quote <ArrowRight className="h-4 w-4" />
    </a>
  );
}

function HoaPage() {
  return (
    <main>
      {/* Header */}
      <header className="sticky top-0 z-20 border-b bg-background">
        <div className="container-cc flex h-16 items-center justify-between">
          <a href="https://www.completecontroller.com" className="font-display text-lg text-foreground">
            Complete Controller
          </a>
          <a href={QUOTE_URL} className="hidden rounded-sm bg-accent px-4 py-2 text-xs font-semibold text-accent-foreground sm:inline-flex">
            Get a Free Quote
          </a>
        </div>
      </header>

      {/* Hero */}
      <section className="relative flex min-h-[clamp(480px,68vh,680px)] items-center overflow-hidden bg-brand-dark">
        <img src={hero} alt="Bright community clubhouse overlooking a pool and townhomes" width={1920} height={1088} className="absolute inset-0 h-full w-full object-cover" />
        <div className="absolute inset-0 bg-hero-overlay" />
        <div className="container-cc relative z-10 py-24 text-inverse">
          <p className="eyebrow mb-5 text-accent">HOA Bookkeeping</p>
          <h1 className="text-h1 max-w-xl">
            HOA Bookkeeping Services for <em className="font-normal text-accent">Stronger</em> Community Management
          </h1>
          <p className="text-body mt-6 max-w-md opacity-90">
            Complete Controller helps homeowner associations maintain accurate books, improve financial transparency, track assessments, and provide board-ready reporting that supports better decisions for your community.
          </p>
          <div className="mt-8"><QuoteButton /></div>
        </div>
      </section>

      {/* Intro + quote card */}
      <section className="section-pad">
        <div className="container-cc grid items-start gap-12 lg:grid-cols-[1.3fr_1fr] lg:gap-20">
          <div>
            <p className="eyebrow mb-4 text-primary">For boards & managers</p>
            <h2 className="text-h2">Stay organized, transparent, and prepared.</h2>
            <div className="text-body mt-6 space-y-4 text-muted-foreground">
              <p>Managing an HOA means balancing homeowner expectations, vendor relationships, reserve planning, and financial accountability.</p>
              <p>Whether you're a self-managed association, HOA board, or community management company, maintaining accurate financial records is critical to protecting your community's long-term financial health.</p>
              <p>Complete Controller provides outsourced bookkeeping solutions designed to help associations stay organized, transparent, and prepared for every board meeting, audit, and budgeting season.</p>
            </div>
          </div>
          <div className="rounded-md border-l-2 border-accent bg-muted p-8">
            <p className="eyebrow text-accent">Free consultation</p>
            <h3 className="text-h3 mt-3">See what clean HOA books cost.</h3>
            <ul className="text-body mt-5 space-y-2 text-muted-foreground">
              {["Custom quote for your association", "No long-term commitment to start", "Board-ready reports from month one"].map((t) => (
                <li key={t} className="flex gap-3"><Check className="mt-1.5 h-3.5 w-3.5 shrink-0 text-primary" />{t}</li>
              ))}
            </ul>
            <div className="mt-6"><QuoteButton /></div>
          </div>
        </div>
      </section>

      {/* Challenges */}
      <section className="section-pad bg-muted">
        <div className="container-cc">
          <p className="eyebrow mb-4 text-primary">The challenge</p>
          <h2 className="text-h2 max-w-xl">Common financial challenges facing HOAs</h2>
          <div className="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {challenges.map(({ icon: Icon, title, copy }) => (
              <article key={title} className="rounded-md border bg-card p-7 shadow-card transition-transform duration-300 hover:-translate-y-1">
                <span className="inline-flex h-9 w-9 items-center justify-center rounded-sm bg-brand-tint text-primary"><Icon className="h-4 w-4" /></span>
                <h3 className="text-h3 mt-5">{title}</h3>
                <p className="text-body mt-2 text-muted-foreground">{copy}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* Why choose */}
      <section className="section-pad">
        <div className="container-cc">
          <div className="max-w-xl">
            <p className="eyebrow mb-4 text-primary">Why us</p>
            <h2 className="text-h2">Why HOA boards choose Complete Controller</h2>
          </div>
          <div className="mt-12 grid gap-10 border-t pt-10 md:grid-cols-3">
            {reasons.map(({ icon: Icon, title, copy }, i) => (
              <div key={title}>
                <div className="flex items-start justify-between gap-4">
                  <h3 className="font-display text-[1.75rem] leading-tight">{title}</h3>
                  <Icon aria-hidden="true" className="mt-1 h-8 w-8 shrink-0 text-accent" />
                </div>
                <p className="text-body mt-4 text-muted-foreground">{copy}</p>
                <span aria-hidden="true" className="mt-6 block text-xs tabular-nums text-brand-soft">0{i + 1}</span>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Expertise */}
      <section className="section-pad bg-brand-dark text-inverse">
        <div className="container-cc grid gap-12 lg:grid-cols-2 lg:gap-20">
          <div>
            <p className="eyebrow mb-4 text-accent">Industry expertise</p>
            <h2 className="text-h2">We understand HOA financial operations.</h2>
            <p className="text-body mt-6 opacity-85">HOAs face unique financial responsibilities that require accurate tracking, organized records, and ongoing transparency.</p>
            <p className="text-body mt-4 opacity-85">Because we understand how homeowner associations operate, we can help create cleaner books and more meaningful financial reporting.</p>
            <div className="mt-10"><QuoteButton /></div>
          </div>
          <div>
            <p className="eyebrow mb-5 opacity-70">Our team understands</p>
            <ul className="text-body grid gap-x-6 sm:grid-cols-2">
              {expertise.map((e) => (
                <li key={e} className="flex items-center gap-3 border-b border-brand-soft/30 py-3">
                  <Check className="h-3.5 w-3.5 shrink-0 text-accent" />{e}
                </li>
              ))}
            </ul>
          </div>
        </div>
      </section>

      {/* Client testimonials */}
      <section className="section-pad">
        <div className="container-cc">
          <div className="mx-auto max-w-xl text-center">
            <p className="eyebrow mb-4 text-primary">Client feedback</p>
            <h2 className="text-h2">Trusted by businesses that value financial clarity</h2>
          </div>
          <div className="mt-14 grid gap-5 md:grid-cols-3">
            {testimonials.map(({ quote, name, role, org }) => (
              <figure key={name} className="flex flex-col rounded-md border bg-card p-7 shadow-card">
                <span aria-hidden="true" className="font-display text-5xl leading-[0.6] text-brand-soft/40">&ldquo;</span>
                <blockquote className="font-display mt-4 grow text-[1.0625rem] leading-relaxed text-foreground">
                  {quote}
                </blockquote>
                <figcaption className="mt-7 border-t pt-4">
                  <span className="text-body font-semibold text-foreground">{name}</span>
                  <span className="text-body mt-1 block text-muted-foreground">{role ? `${role}, ${org}` : org}</span>
                </figcaption>
              </figure>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ */}
      <section className="section-pad bg-muted">
        <div className="container-narrow">
          <p className="eyebrow mb-4 text-center text-primary">FAQ</p>
          <h2 className="text-h2 text-center">Questions from HOA boards</h2>
          <div className="mt-10 space-y-3">
            {faqs.map((f) => (
              <details key={f.q} className="group rounded-md border bg-card px-6 py-5">
                <summary className="flex cursor-pointer list-none items-start justify-between gap-6 font-display text-h3">
                  {f.q}
                  <Plus className="mt-1 h-5 w-5 shrink-0 text-accent transition-transform group-open:rotate-45" />
                </summary>
                <p className="text-body mt-3 text-muted-foreground">{f.a}</p>
              </details>
            ))}
          </div>
        </div>
      </section>


      {/* Final CTA */}

      <section className="section-pad bg-primary text-center text-primary-foreground">
        <div className="container-narrow">
          <h2 className="text-h2">Ready for board-ready books?</h2>
          <p className="text-body mx-auto mt-4 max-w-md opacity-90">Give your community the financial transparency it deserves.</p>
          <div className="mt-10"><QuoteButton /></div>
        </div>
      </section>

      <footer className="bg-brand-dark py-10 text-center text-xs text-inverse opacity-80">
        © {new Date().getFullYear()} Complete Controller. All rights reserved.
      </footer>
    </main>
  );
}
