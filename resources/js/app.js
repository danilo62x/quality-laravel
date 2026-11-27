import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts';
import i18n, {
  LANGUAGES,
  formatCompact,
  formatDate,
  formatDateTime,
  formatTime,
  formatNumber,
  formatMonthLabel,
  formatMonthLong,
  formatIndicatorValue,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ncsPage(), …) são funções declaradas
// num <script>, fora do escopo de expressão do Alpine — que é onde o with(scope)
// coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

window.ApexCharts = ApexCharts;

// ─── localStorage helpers (espelham o persist do zustand) ───────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // o persist do zustand embrulha o estado em { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state, version = 0) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version }));
  } catch (_) {}
}

const QU = window.QU || {};
const clone = (value) => JSON.parse(JSON.stringify(value ?? null));
const nextId = (rows) => (rows.length ? Math.max(...rows.map((r) => r.id)) + 1 : 1);

function isoNow() {
  return new Date().toISOString();
}

function inDays(days) {
  const d = new Date();
  d.setDate(d.getDate() + days);
  return d.toISOString();
}

// ===========================================================================
// Imagens — porte de quality/react src/data/mock.ts
// Nunca use picsum.photos: a URL é determinística por semente.
// ===========================================================================
const IMG = {
  work: [
    '1497366216548-37526070297c',
    '1497366811353-6870744d04b2',
    '1542744173-8e7e53415bb0',
    '1568992687947-868a62a9f521',
    '1521737711867-e3b97375f902',
    '1504384308090-c894fdcc538d',
    '1560264280-88b68371db39',
    '1486312338219-ce68d2c6f44d',
    '1521791136064-7986c2920216',
    '1560472354-b33ff0c44a43',
    '1516321318423-f06f85e504b3',
    '1600880292203-757bb62b4baf',
  ],
  people: [
    '1500648767791-00dcc994a43e',
    '1494790108377-be9c29b29330',
    '1507003211169-0a1dd7228f2d',
    '1438761681033-6461ffad8d80',
    '1633332755192-727a05c4013d',
    '1573496359142-b8d87734a5a2',
  ],
};

function imgHash(s) {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
  return h;
}

function imgCategory(seed) {
  const s = String(seed).toLowerCase();
  if (/author|avatar|auditor|member|people|person|pessoa|profile|staff|team|user/.test(s)) return 'people';
  return 'work';
}

function unsplash(id, w, h) {
  return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

/** URL determinística por semente — capas de processo/auditoria e avatares. */
export function quImage(seed, w = 960, h = 640) {
  const ids = IMG[imgCategory(seed)];
  return unsplash(ids[imgHash('qu-' + String(seed)) % ids.length], w, h);
}
window.quImage = quImage;

// ===========================================================================
// Consultas derivadas — porte 1:1 de quality/react src/data/query.ts
//
// Regra de ouro deste template: **nada de derivado é gravado**. Status da NC,
// atraso de ação, revisão de documento, situação do indicador e vencimento de
// treinamento saem sempre daqui, a partir do que já foi preenchido.
// ===========================================================================
const DAY = 86400000;

const QUQ = {
  NC_FLOW: ['aberta', 'em-analise', 'em-acao', 'aguardando-eficacia', 'encerrada'],
  SEVERITY_ORDER: ['critica', 'alta', 'media', 'baixa'],
  EFFECTIVENESS_WAIT_DAYS: 30,
  REVIEW_WARN_DAYS: 60,
  TRAINING_WARN_DAYS: 60,

  // ---- Lookups ----
  processById(list, id) {
    return list.find((p) => p.id === id);
  },
  processBySlug(list, slug) {
    return list.find((p) => p.slug === slug);
  },
  personById(list, id) {
    if (id === null || id === undefined) return undefined;
    return list.find((p) => p.id === id);
  },
  roleById(list, id) {
    return list.find((r) => r.id === id);
  },
  trainingById(list, id) {
    return list.find((t) => t.id === id);
  },
  ncById(list, id) {
    return list.find((n) => n.id === id);
  },
  /** Aceita o id numérico ou o código (`NC-2026-013`) que aparece na URL. */
  ncByRef(list, ref) {
    const asNumber = Number(ref);
    if (!Number.isNaN(asNumber)) {
      const byId = list.find((n) => n.id === asNumber);
      if (byId) return byId;
    }
    const wanted = String(ref).toLowerCase();
    return list.find((n) => n.code.toLowerCase() === wanted);
  },
  auditById(list, id) {
    if (id === null || id === undefined) return undefined;
    return list.find((a) => a.id === id);
  },
  docById(list, id) {
    return list.find((d) => d.id === id);
  },
  indicatorById(list, id) {
    return list.find((i) => i.id === id);
  },
  slugify(value) {
    return String(value)
      .normalize('NFD')
      .replace(/[̀-ͯ]/g, '')
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/(^-|-$)/g, '');
  },

  // ---- Datas ----
  /** Dias inteiros até a data (negativo = já passou). */
  daysUntil(iso, now = new Date()) {
    const target = new Date(iso);
    target.setHours(0, 0, 0, 0);
    const today = new Date(now);
    today.setHours(0, 0, 0, 0);
    return Math.round((target.getTime() - today.getTime()) / DAY);
  },
  /** Sobe N meses respeitando fim de mês (31/01 + 1 mês = 28/02, não 03/03). */
  addMonths(iso, months) {
    const d = new Date(iso);
    const day = d.getDate();
    d.setMonth(d.getMonth() + months);
    if (d.getDate() < day) d.setDate(0);
    return d.toISOString();
  },
  monthKeyOf(iso) {
    const d = new Date(iso);
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
  },

  // ---- Não conformidade: o status é derivado ----
  ncStep(status) {
    return Math.max(0, QUQ.NC_FLOW.indexOf(status));
  },
  filledWhys(nc) {
    return nc.whys.filter((w) => w.trim() !== '');
  },
  /** Há análise de causa quando existe ao menos um porquê ou a categoria escolhida. */
  hasCause(nc) {
    return nc.causeCategory !== null || QUQ.filledWhys(nc).length > 0;
  },
  /** A causa está fechada quando os cinco porquês e a categoria estão preenchidos. */
  causeComplete(nc) {
    return nc.causeCategory !== null && QUQ.filledWhys(nc).length === 5;
  },
  allActionsDone(nc) {
    return nc.actions.length > 0 && nc.actions.every((a) => a.doneAt !== null);
  },
  openActions(nc) {
    return nc.actions.filter((a) => a.doneAt === null);
  },
  /** Situação da NC a partir do que já foi preenchido — nunca escolhida à mão. */
  deriveNcStatus(nc) {
    if (nc.effectiveness !== null && nc.effectiveness.ok) return 'encerrada';
    if (nc.actions.length > 0) {
      if (!QUQ.allActionsDone(nc)) return 'em-acao';
      // Plano concluído: aguarda verificação. Eficácia reprovada volta ao plano.
      return nc.effectiveness !== null ? 'em-acao' : 'aguardando-eficacia';
    }
    if (QUQ.hasCause(nc)) return 'em-analise';
    return 'aberta';
  },
  /** O que falta para a NC sair da etapa atual — o texto vem da tradução. */
  ncNeed(nc) {
    const status = QUQ.deriveNcStatus(nc);
    if (status === 'encerrada') return { key: 'done' };
    if (status === 'aguardando-eficacia') return { key: 'effectiveness' };
    if (status === 'em-acao') {
      if (nc.effectiveness !== null && !nc.effectiveness.ok) return { key: 'reopened' };
      return { key: 'finishActions', count: QUQ.openActions(nc).length };
    }
    if (status === 'em-analise') return nc.actions.length === 0 ? { key: 'actions' } : { key: 'cause' };
    return { key: 'cause' };
  },

  // ---- Cinco porquês ----
  /** O campo seguinte só abre quando o anterior está respondido. */
  whyEnabled(whys, index) {
    if (index === 0) return true;
    return (whys[index - 1] ?? '').trim() !== '';
  },
  /** Índice do próximo porquê a responder; `-1` quando os cinco estão prontos. */
  nextWhyIndex(whys) {
    for (let i = 0; i < 5; i++) {
      if ((whys[i] ?? '').trim() === '') return i;
    }
    return -1;
  },

  // ---- Ações ----
  /** Ação atrasada: prazo no passado e ainda sem conclusão. */
  isActionLate(action, now = new Date()) {
    return action.doneAt === null && QUQ.daysUntil(action.dueAt, now) < 0;
  },
  actionLateDays(action, now = new Date()) {
    if (!QUQ.isActionLate(action, now)) return 0;
    return -QUQ.daysUntil(action.dueAt, now);
  },
  lateActions(nc, now = new Date()) {
    return nc.actions.filter((a) => QUQ.isActionLate(a, now));
  },
  /** Todas as ações em aberto do sistema, da mais atrasada para a mais folgada. */
  pendingActions(ncs, now = new Date()) {
    const rows = [];
    for (const nc of ncs) {
      for (const action of nc.actions) {
        if (action.doneAt !== null) continue;
        const daysLeft = QUQ.daysUntil(action.dueAt, now);
        rows.push({ nc, action, daysLeft, late: daysLeft < 0 });
      }
    }
    return rows.sort((a, b) => a.daysLeft - b.daysLeft);
  },
  lateActionCount(ncs, now = new Date()) {
    return QUQ.pendingActions(ncs, now).filter((r) => r.late).length;
  },

  // ---- Eficácia ----
  lastActionDoneAt(nc) {
    const done = nc.actions.map((a) => a.doneAt).filter((d) => d !== null);
    if (done.length === 0) return null;
    return done.sort()[done.length - 1];
  },
  /** Pode verificar a eficácia? Só com plano de ação existente e inteiramente concluído. */
  effectivenessCheck(nc, now = new Date()) {
    if (nc.actions.length === 0) return { can: false, reason: 'noActions' };
    const pending = QUQ.openActions(nc);
    if (pending.length > 0) {
      return {
        can: false,
        reason: 'openActions',
        pending: pending.length,
        late: pending.filter((a) => QUQ.isActionLate(a, now)).length,
      };
    }
    const last = QUQ.lastActionDoneAt(nc);
    const suggestedFrom = QUQ.addMonths(last, 1);
    return { can: true, suggestedFrom, ripe: QUQ.daysUntil(suggestedFrom, now) <= 0 };
  },

  // ---- Recortes de NC ----
  isNcOpen(nc) {
    return nc.status !== 'encerrada';
  },
  openNcs(ncs) {
    return ncs.filter(QUQ.isNcOpen);
  },
  /** NC vencida: prazo de tratamento no passado e ainda não encerrada. */
  isNcLate(nc, now = new Date()) {
    return QUQ.isNcOpen(nc) && QUQ.daysUntil(nc.dueAt, now) < 0;
  },
  severityRank(severity) {
    return QUQ.SEVERITY_ORDER.indexOf(severity);
  },
  ncsOfProcess(ncs, processId) {
    return ncs.filter((n) => n.processId === processId);
  },
  ncsOfAudit(ncs, auditId) {
    return ncs.filter((n) => n.auditId === auditId);
  },
  countByStatus(ncs) {
    const out = { aberta: 0, 'em-analise': 0, 'em-acao': 0, 'aguardando-eficacia': 0, encerrada: 0 };
    for (const nc of ncs) out[nc.status] += 1;
    return out;
  },
  countBySeverity(ncs) {
    const out = { baixa: 0, media: 0, alta: 0, critica: 0 };
    for (const nc of ncs) out[nc.severity] += 1;
    return out;
  },
  /** NCs por processo — a barra do painel. */
  ncsByProcess(ncs, processes) {
    return processes
      .map((p) => ({
        processId: p.id,
        open: ncs.filter((n) => n.processId === p.id && QUQ.isNcOpen(n)).length,
        total: ncs.filter((n) => n.processId === p.id).length,
      }))
      .sort((a, b) => b.open - a.open || b.total - a.total);
  },
  /** Autor do registro. `null` quando o reporte veio anônimo — a tela não inventa. */
  ncAuthor(nc, people) {
    if (nc.anonymous) return null;
    return QUQ.personById(people, nc.openedById) ?? null;
  },
  /** Dias corridos de tratamento — encerra na verificação de eficácia. */
  ncAgeDays(nc, now = new Date()) {
    const end = nc.effectiveness ? new Date(nc.effectiveness.checkedAt) : now;
    return Math.max(0, Math.round((end.getTime() - new Date(nc.openedAt).getTime()) / DAY));
  },

  // ---- Documentos controlados ----
  nextReviewAt(doc) {
    return QUQ.addMonths(doc.lastReviewAt, doc.reviewEveryMonths);
  },
  docReviewState(doc, now = new Date()) {
    if (doc.status !== 'vigente') return 'na';
    const left = QUQ.daysUntil(QUQ.nextReviewAt(doc), now);
    if (left < 0) return 'vencido';
    if (left <= QUQ.REVIEW_WARN_DAYS) return 'a-vencer';
    return 'em-dia';
  },
  docReviewDays(doc, now = new Date()) {
    return QUQ.daysUntil(QUQ.nextReviewAt(doc), now);
  },
  /** Documentos vigentes que já passaram (ou estão perto) da revisão. */
  docsToReview(docs, now = new Date()) {
    return docs
      .filter((d) => {
        const state = QUQ.docReviewState(d, now);
        return state === 'vencido' || state === 'a-vencer';
      })
      .sort((a, b) => QUQ.docReviewDays(a, now) - QUQ.docReviewDays(b, now));
  },
  /** Próxima versão maior: `3.0` vira `4.0`, `0.3` vira `1.0`. */
  bumpVersion(version) {
    const major = Number.parseInt(String(version).split('.')[0] ?? '0', 10);
    return (Number.isNaN(major) ? 1 : major + 1) + '.0';
  },
  docsByStatus(docs, status) {
    return docs.filter((d) => d.status === status);
  },

  // ---- Indicadores ----
  tolerance(goal) {
    return goal === 0 ? 1 : Math.abs(goal) * 0.1;
  },
  indicatorStateOf(direction, goal, value) {
    const tol = QUQ.tolerance(goal);
    if (direction === 'maior-melhor') {
      if (value >= goal) return 'na-meta';
      return value >= goal - tol ? 'atencao' : 'fora';
    }
    if (value <= goal) return 'na-meta';
    return value <= goal + tol ? 'atencao' : 'fora';
  },
  lastValue(indicator) {
    const point = indicator.series[indicator.series.length - 1];
    return point ? point.value : null;
  },
  indicatorState(indicator) {
    const value = QUQ.lastValue(indicator);
    if (value === null) return null;
    return QUQ.indicatorStateOf(indicator.direction, indicator.goal, value);
  },
  /** Tendência dos últimos três meses da série. */
  indicatorTrend(indicator) {
    const points = indicator.series.slice(-3);
    if (points.length < 2) {
      return { delta: 0, pct: null, direction: 'estavel', improving: null, months: points.length };
    }
    const first = points[0].value;
    const last = points[points.length - 1].value;
    const delta = last - first;
    const flat = Math.abs(delta) < 1e-9;
    const pct = first === 0 ? null : (delta / Math.abs(first)) * 100;
    const direction = flat ? 'estavel' : delta > 0 ? 'sobe' : 'desce';
    const improving = flat ? null : indicator.direction === 'maior-melhor' ? delta > 0 : delta < 0;
    return { delta, pct, direction, improving, months: points.length };
  },
  onTargetCount(indicators) {
    return indicators.filter((i) => QUQ.indicatorState(i) === 'na-meta').length;
  },
  onTargetRatio(indicators) {
    if (indicators.length === 0) return 0;
    return QUQ.onTargetCount(indicators) / indicators.length;
  },

  // ---- Auditorias ----
  answeredItems(audit) {
    return audit.items.filter((i) => i.result !== 'pendente');
  },
  auditComplete(audit) {
    return audit.items.length > 0 && audit.items.every((i) => i.result !== 'pendente');
  },
  auditProgress(audit) {
    if (audit.items.length === 0) return 0;
    return QUQ.answeredItems(audit).length / audit.items.length;
  },
  auditState(audit, now = new Date()) {
    if (audit.doneAt !== null) return 'realizada';
    if (QUQ.answeredItems(audit).length > 0) return 'em-andamento';
    return QUQ.daysUntil(audit.plannedFor, now) < 0 ? 'atrasada' : 'planejada';
  },
  auditTally(audit) {
    const out = { conforme: 0, naoConforme: 0, observacao: 0, na: 0, pendente: 0 };
    for (const item of audit.items) {
      if (item.result === 'conforme') out.conforme += 1;
      else if (item.result === 'nao-conforme') out.naoConforme += 1;
      else if (item.result === 'observacao') out.observacao += 1;
      else if (item.result === 'na') out.na += 1;
      else out.pendente += 1;
    }
    return out;
  },
  auditsInMonth(audits, now = new Date()) {
    const key = QUQ.monthKeyOf(now.toISOString());
    return audits.filter((a) => a.doneAt !== null && QUQ.monthKeyOf(a.doneAt) === key);
  },
  auditsPlannedAhead(audits, now = new Date()) {
    return audits
      .filter((a) => a.doneAt === null)
      .sort((a, b) => QUQ.daysUntil(a.plannedFor, now) - QUQ.daysUntil(b.plannedFor, now));
  },

  // ---- Treinamentos ----
  trainingExpiry(training, doneAt) {
    return QUQ.addMonths(doneAt, training.validMonths);
  },
  personTraining(person, training, now = new Date()) {
    const record = person.trainings.find((t) => t.trainingId === training.id);
    if (!record) {
      return { trainingId: training.id, personId: person.id, state: 'pendente', doneAt: null, expiresAt: null, daysLeft: null };
    }
    const expiresAt = QUQ.trainingExpiry(training, record.doneAt);
    const daysLeft = QUQ.daysUntil(expiresAt, now);
    const state = daysLeft < 0 ? 'vencido' : daysLeft <= QUQ.TRAINING_WARN_DAYS ? 'a-vencer' : 'em-dia';
    return { trainingId: training.id, personId: person.id, state, doneAt: record.doneAt, expiresAt, daysLeft };
  },
  trainingRequired(training, roleId) {
    return training.roleIds.includes(roleId);
  },
  requiredTrainings(trainings, roleId) {
    return trainings.filter((t) => QUQ.trainingRequired(t, roleId));
  },
  peopleOfRole(people, roleId) {
    return people.filter((p) => p.roleId === roleId);
  },
  /** Uma célula da matriz cargo × treinamento. */
  matrixCell(people, training, roleId, now = new Date()) {
    const cell = {
      roleId,
      trainingId: training.id,
      required: QUQ.trainingRequired(training, roleId),
      total: 0,
      emDia: 0,
      aVencer: 0,
      vencido: 0,
      pendente: 0,
    };
    if (!cell.required) return cell;
    for (const person of QUQ.peopleOfRole(people, roleId)) {
      cell.total += 1;
      const state = QUQ.personTraining(person, training, now).state;
      if (state === 'em-dia') cell.emDia += 1;
      else if (state === 'a-vencer') cell.aVencer += 1;
      else if (state === 'vencido') cell.vencido += 1;
      else cell.pendente += 1;
    }
    return cell;
  },
  /** Situação da célula inteira: o pior caso manda na cor. */
  cellState(cell) {
    if (!cell.required || cell.total === 0) return null;
    if (cell.vencido > 0) return 'vencido';
    if (cell.pendente > 0) return 'pendente';
    if (cell.aVencer > 0) return 'a-vencer';
    return 'em-dia';
  },
  /** Uma linha por pessoa, só com os treinamentos exigidos pelo cargo dela. */
  personTrainingRows(people, trainings, now = new Date()) {
    return people.map((person) => {
      const cells = QUQ.requiredTrainings(trainings, person.roleId).map((t) => QUQ.personTraining(person, t, now));
      return {
        person,
        cells,
        vencido: cells.filter((c) => c.state === 'vencido').length,
        aVencer: cells.filter((c) => c.state === 'a-vencer').length,
        pendente: cells.filter((c) => c.state === 'pendente').length,
        emDia: cells.filter((c) => c.state === 'em-dia').length,
      };
    });
  },
  trainingTally(people, trainings, now = new Date()) {
    const out = { emDia: 0, aVencer: 0, vencido: 0, pendente: 0, total: 0 };
    for (const row of QUQ.personTrainingRows(people, trainings, now)) {
      out.emDia += row.emDia;
      out.aVencer += row.aVencer;
      out.vencido += row.vencido;
      out.pendente += row.pendente;
      out.total += row.cells.length;
    }
    return out;
  },
  peopleWithExpired(people, trainings, now = new Date()) {
    return QUQ.personTrainingRows(people, trainings, now)
      .filter((r) => r.vencido > 0)
      .map((r) => r.person);
  },

  // ---- Ícones/cores por categoria (porte de components/qu/StatusPill.tsx) ----
  NC_STATUS_ICON: {
    aberta: 'alert-circle',
    'em-analise': 'fishbone',
    'em-acao': 'clipboard-list',
    'aguardando-eficacia': 'clock',
    encerrada: 'check-circle',
  },
  NC_STATUS_COLOR: { aberta: 'error', 'em-analise': 'warning', 'em-acao': 'brand', 'aguardando-eficacia': 'gray', encerrada: 'success' },
  SEVERITY_COLOR: { baixa: 'gray', media: 'brand', alta: 'warning', critica: 'error' },
  ORIGIN_ICON: { auditoria: 'clipboard-check', cliente: 'user', processo: 'factory', fornecedor: 'truck', publico: 'globe' },
  ACTION_KIND_COLOR: { contencao: 'error', corretiva: 'brand', preventiva: 'success' },
  CAUSE_ICON: { metodo: 'list', maquina: 'wrench', 'mao-de-obra': 'users', material: 'package', medida: 'target', 'meio-ambiente': 'globe' },
  DOC_STATUS_COLOR: { rascunho: 'gray', 'em-aprovacao': 'warning', vigente: 'success', obsoleto: 'error' },
  DOC_STATUS_ICON: { rascunho: 'edit', 'em-aprovacao': 'clock', vigente: 'file-check', obsoleto: 'archive' },
  REVIEW_COLOR: { 'em-dia': 'success', 'a-vencer': 'warning', vencido: 'error', na: 'gray' },
  RESULT_ICON: { pendente: 'clock', conforme: 'check', 'nao-conforme': 'x-circle', observacao: 'eye', na: 'minus' },
  RESULT_COLOR: { pendente: 'gray', conforme: 'success', 'nao-conforme': 'error', observacao: 'warning', na: 'gray' },
  AUDIT_STATE_COLOR: { planejada: 'gray', atrasada: 'error', 'em-andamento': 'brand', realizada: 'success' },
  INDICATOR_COLOR: { 'na-meta': 'success', atencao: 'warning', fora: 'error' },
  TRAINING_ICON: { 'em-dia': 'check-circle', 'a-vencer': 'clock', vencido: 'alert-triangle', pendente: 'minus' },
  TRAINING_COLOR: { 'em-dia': 'success', 'a-vencer': 'warning', vencido: 'error', pendente: 'gray' },
  /** Quadradinho da matriz cargo × treinamento. */
  TRAINING_CELL_CLASS: {
    'em-dia': 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
    'a-vencer': 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
    vencido: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
    pendente: 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
  },
};
window.QUQ = QUQ;

/** Formatadores expostos para as fábricas de página (fora do escopo do Alpine). */
window.quFormat = {
  date: (iso) => (iso ? formatDate(iso, i18n.lang) : '—'),
  datetime: (iso) => (iso ? formatDateTime(iso, i18n.lang) : '—'),
  time: (iso) => (iso ? formatTime(iso, i18n.lang) : '—'),
  number: (v) => formatNumber(v ?? 0, i18n.lang),
  compact: (v) => formatCompact(v ?? 0, i18n.lang),
  monthLabel: (key) => formatMonthLabel(key, i18n.lang),
  monthLong: (key) => formatMonthLong(key, i18n.lang),
  indicator: (value, unit) => formatIndicatorValue(value, unit, i18n.lang),
};

// ─── Magics de i18n e formatação ────────────────────────────────────────────
// Cada magic toca o `ui.lang` reativo para que x-text/x-bind rodem de novo
// quando o idioma muda (deixa a interface inteira reativa à troca de idioma).
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};

Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return iso ? formatDate(iso, i18n.lang) : '—';
});
Alpine.magic('datetime', () => (iso) => {
  touchLang();
  return iso ? formatDateTime(iso, i18n.lang) : '—';
});
Alpine.magic('time', () => (iso) => {
  touchLang();
  return iso ? formatTime(iso, i18n.lang) : '—';
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value ?? 0, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value ?? 0, i18n.lang);
});
Alpine.magic('monthLabel', () => (key) => {
  touchLang();
  return formatMonthLabel(key, i18n.lang);
});
Alpine.magic('monthLong', () => (key) => {
  touchLang();
  return formatMonthLong(key, i18n.lang);
});
/** Valor de indicador com a unidade — `1.5%`, `30 dias`, `8.5 pts`. */
Alpine.magic('iv', () => (value, unit) => {
  touchLang();
  return formatIndicatorValue(value, unit, i18n.lang);
});
/** Consultas derivadas de forma reativa ao idioma (rótulos traduzidos). */
Alpine.magic('q', () => QUQ);

// ─── UI store — chave: qu-ui ────────────────────────────────────────────────
let toastId = 0;
const savedUi = load('qu-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.sidebarCollapsed;
      this.cookiesAccepted;
      this.applyTheme();
      save('qu-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — chave: qu-auth (demo qualidade@conforme.com / demo123) ────
Alpine.store('auth', {
  user: load('qu-auth', { user: null }).user ?? null,

  init() {
    // A sessão do Laravel é a fonte da verdade: entrou pelo /login, o store
    // acompanha; saiu, o store esvazia.
    this.user = QU.user ?? null;
    Alpine.effect(() => {
      this.user;
      save('qu-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
  get initials() {
    if (!this.user) return '?';
    return this.user.name
      .split(' ')
      .slice(0, 2)
      .map((w) => (w[0] || '').toUpperCase())
      .join('');
  },
});

// ─── Filtros — chave: qu-filters ────────────────────────────────────────────
const savedFilters = load('qu-filters', {});
Alpine.store('filters', {
  /** Busca por código, título ou local da NC. */
  search: '',
  processId: savedFilters.processId ?? 'todos',
  origin: savedFilters.origin ?? 'todos',
  severity: savedFilters.severity ?? 'todos',
  status: savedFilters.status ?? 'todos',
  /** Janela de análise usada no painel e nos indicadores. */
  period: savedFilters.period ?? '12m',

  init() {
    Alpine.effect(() => {
      this.processId;
      this.origin;
      this.severity;
      this.status;
      this.period;
      save('qu-filters', {
        processId: this.processId,
        origin: this.origin,
        severity: this.severity,
        status: this.status,
        period: this.period,
      });
    });
  },
  setSearch(v) {
    this.search = v;
  },
  setProcessId(v) {
    this.processId = v;
  },
  setOrigin(v) {
    this.origin = v;
  },
  setSeverity(v) {
    this.severity = v;
  },
  setStatus(v) {
    this.status = v;
  },
  setPeriod(v) {
    this.period = v;
  },
  clear() {
    this.search = '';
    this.processId = 'todos';
    this.origin = 'todos';
    this.severity = 'todos';
    this.status = 'todos';
  },
  /** Quantos filtros da listagem estão ativos (o período não conta). */
  get activeCount() {
    return [
      this.search !== '',
      this.processId !== 'todos',
      this.origin !== 'todos',
      this.severity !== 'todos',
      this.status !== 'todos',
    ].filter(Boolean).length;
  },
});

// ─── QMS store — chave: qu-data ─────────────────────────────────────────────
// Espelha quality/react src/stores/qms.ts: processos, pessoas, NCs, auditorias,
// documentos, indicadores e treinamentos, com as mesmas regras e as mesmas
// recusas (eficácia bloqueada com ação em aberto, auditoria com checklist
// pendente, documento obsoleto que não pode mais ser aprovado).
function isUntouched(nc) {
  return (
    nc.actions.length === 0 &&
    nc.effectiveness === null &&
    nc.causeCategory === null &&
    nc.whys.every((w) => w.trim() === '')
  );
}

function seedQms() {
  return {
    processes: clone(QU.processes || []),
    people: clone(QU.people || []),
    roles: clone(QU.roles || []),
    ncs: clone(QU.ncs || []),
    audits: clone(QU.audits || []),
    docs: clone(QU.docs || []),
    indicators: clone(QU.indicators || []),
    trainings: clone(QU.trainings || []),
    standards: clone(QU.standards || []),
    certifications: clone(QU.certifications || []),
    organization: clone(QU.organization || {}),
  };
}

const savedQms = load('qu-data', null);

Alpine.store('qms', {
  ...(savedQms && savedQms.ncs ? savedQms : seedQms()),

  init() {
    Alpine.effect(() => {
      // Toca cada coleção para o efeito reagir a qualquer alteração.
      this.processes.length;
      this.people.length;
      this.ncs.length;
      this.audits.length;
      this.docs.length;
      this.indicators.length;
      this.trainings.length;
      JSON.stringify(this.organization);
      save(
        'qu-data',
        {
          processes: this.processes,
          people: this.people,
          roles: this.roles,
          ncs: this.ncs,
          audits: this.audits,
          docs: this.docs,
          indicators: this.indicators,
          trainings: this.trainings,
          standards: this.standards,
          certifications: this.certifications,
          organization: this.organization,
        },
        1
      );
    });
  },

  /** Tudo que as consultas derivadas precisam, num objeto só. */
  get data() {
    return {
      processes: this.processes,
      people: this.people,
      ncs: this.ncs,
      audits: this.audits,
      docs: this.docs,
      indicators: this.indicators,
      trainings: this.trainings,
    };
  },

  refresh(nc) {
    nc.status = QUQ.deriveNcStatus(nc);
    return nc;
  },
  ncCode() {
    const year = new Date().getFullYear();
    const seq = this.ncs.filter((n) => n.code.includes(String(year))).length + 1;
    return 'NC-' + year + '-' + String(seq).padStart(3, '0');
  },

  // ---- Não conformidades ----
  openNc(data) {
    const nc = this.refresh({
      id: nextId(this.ncs),
      code: this.ncCode(),
      title: data.title,
      description: data.description,
      processId: data.processId,
      origin: data.origin,
      severity: data.severity,
      status: 'aberta',
      openedAt: isoNow(),
      dueAt: inDays(data.dueInDays ?? 30),
      openedById: data.anonymous ? null : data.openedById,
      anonymous: data.anonymous,
      location: data.location,
      evidence: data.evidence,
      whys: ['', '', '', '', ''],
      causeCategory: null,
      actions: [],
      effectiveness: null,
      auditId: null,
    });
    this.ncs.unshift(nc);
    return nc;
  },
  updateNc(id, patch) {
    const nc = this.ncs.find((n) => n.id === id);
    if (!nc) return;
    Object.assign(nc, patch);
    this.refresh(nc);
  },
  removeNc(id) {
    this.ncs = this.ncs.filter((n) => n.id !== id);
    // O item do checklist que gerou a NC perde o vínculo junto.
    for (const a of this.audits) {
      for (const item of a.items) {
        if (item.ncId === id) item.ncId = null;
      }
    }
  },
  /** Apagar um porquê derruba os de baixo: a cadeia de causa se rompe. */
  setWhy(ncId, index, text) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return;
    nc.whys[index] = text;
    if (text.trim() === '') {
      for (let i = index + 1; i < nc.whys.length; i++) nc.whys[i] = '';
    }
    this.refresh(nc);
  },
  setCauseCategory(ncId, category) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return;
    nc.causeCategory = category;
    this.refresh(nc);
  },
  addAction(ncId, data) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return null;
    const action = {
      id: nextId(this.ncs.flatMap((n) => n.actions)),
      kind: data.kind,
      what: data.what,
      ownerId: data.ownerId,
      dueAt: data.dueAt,
      doneAt: null,
      evidence: '',
    };
    nc.actions.push(action);
    this.refresh(nc);
    return action;
  },
  updateAction(ncId, actionId, patch) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return;
    const action = nc.actions.find((a) => a.id === actionId);
    if (!action) return;
    Object.assign(action, patch);
    this.refresh(nc);
  },
  completeAction(ncId, actionId, evidence) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return;
    const action = nc.actions.find((a) => a.id === actionId);
    if (!action) return;
    action.doneAt = action.doneAt ?? isoNow();
    action.evidence = evidence;
    this.refresh(nc);
  },
  /** Reabrir uma ação invalida a verificação que existia. */
  reopenAction(ncId, actionId) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return;
    const action = nc.actions.find((a) => a.id === actionId);
    if (!action) return;
    action.doneAt = null;
    nc.effectiveness = null;
    this.refresh(nc);
  },
  removeAction(ncId, actionId) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return;
    nc.actions = nc.actions.filter((a) => a.id !== actionId);
    this.refresh(nc);
  },
  /**
   * A eficácia só pode ser verificada depois que todas as ações fecharam — é a
   * regra que impede encerrar NC com plano pela metade.
   */
  verifyEffectiveness(ncId, ok, note) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return { ok: false, reason: 'notFound' };
    if (nc.actions.length === 0) return { ok: false, reason: 'noActions' };
    const pending = QUQ.openActions(nc);
    if (pending.length > 0) return { ok: false, reason: 'openActions', pending: pending.length };
    nc.effectiveness = { checkedAt: isoNow(), ok, note };
    this.refresh(nc);
    return { ok: true };
  },
  clearEffectiveness(ncId) {
    const nc = this.ncs.find((n) => n.id === ncId);
    if (!nc) return;
    nc.effectiveness = null;
    this.refresh(nc);
  },

  // ---- Auditorias ----
  addAudit(data) {
    const year = new Date().getFullYear();
    const seq = this.audits.filter((a) => a.code.includes(String(year))).length + 1;
    let itemId = nextId(this.audits.flatMap((a) => a.items)) - 1;
    const audit = {
      id: nextId(this.audits),
      code: 'AI-' + year + '-' + String(seq).padStart(2, '0'),
      standard: data.standard,
      scope: data.scope,
      processIds: [...data.processIds],
      auditorId: data.auditorId,
      plannedFor: data.plannedFor,
      doneAt: null,
      items: data.questions.map((q) => ({
        id: ++itemId,
        requirement: q.requirement,
        question: q.question,
        result: 'pendente',
        note: '',
        ncId: null,
      })),
    };
    this.audits.unshift(audit);
    return audit;
  },
  /**
   * Item marcado como **não conforme abre uma NC vinculada**, e a NC guarda o
   * caminho de volta em `auditId`. Ao sair de não conforme, a NC gerada some
   * se ninguém a tratou; se já tem causa ou ação, permanece e só o vínculo é
   * desfeito.
   */
  setAuditItemResult(auditId, itemId, result, note) {
    const change = { createdNcId: null, removedNcId: null, keptNcId: null };
    const audit = this.audits.find((a) => a.id === auditId);
    const item = audit ? audit.items.find((i) => i.id === itemId) : null;
    if (!audit || !item) return change;

    if (result === 'nao-conforme' && item.ncId === null) {
      const processId = audit.processIds[0] ?? 1;
      const nc = this.refresh({
        id: nextId(this.ncs),
        code: this.ncCode(),
        title: item.question.replace(/\?$/, ''),
        description: note.trim() || 'Achado registrado na auditoria ' + audit.code + ', requisito ' + item.requirement + '.',
        processId,
        origin: 'auditoria',
        severity: 'media',
        status: 'aberta',
        openedAt: isoNow(),
        dueAt: inDays(30),
        openedById: audit.auditorId,
        anonymous: false,
        location: audit.code + ' — requisito ' + item.requirement,
        evidence: note,
        whys: ['', '', '', '', ''],
        causeCategory: null,
        actions: [],
        effectiveness: null,
        auditId: audit.id,
      });
      this.ncs.unshift(nc);
      item.ncId = nc.id;
      change.createdNcId = nc.id;
    } else if (result !== 'nao-conforme' && item.ncId !== null) {
      const linked = this.ncs.find((n) => n.id === item.ncId);
      if (linked && isUntouched(linked)) {
        this.ncs = this.ncs.filter((n) => n.id !== linked.id);
        change.removedNcId = linked.id;
      } else if (linked) {
        linked.auditId = null;
        this.refresh(linked);
        change.keptNcId = linked.id;
      }
      item.ncId = null;
    }

    item.result = result;
    item.note = note;
    return change;
  },
  /** A auditoria só encerra com o checklist inteiro respondido. */
  completeAudit(auditId) {
    const audit = this.audits.find((a) => a.id === auditId);
    if (!audit) return { ok: false, reason: 'notFound' };
    const pending = audit.items.filter((i) => i.result === 'pendente').length;
    if (pending > 0) return { ok: false, reason: 'pendingItems', pending };
    audit.doneAt = isoNow();
    return { ok: true };
  },
  reopenAudit(auditId) {
    const audit = this.audits.find((a) => a.id === auditId);
    if (audit) audit.doneAt = null;
  },
  removeAudit(id) {
    this.audits = this.audits.filter((a) => a.id !== id);
    for (const nc of this.ncs) {
      if (nc.auditId === id) {
        nc.auditId = null;
        this.refresh(nc);
      }
    }
  },

  // ---- Documentos controlados ----
  addDoc(data) {
    const doc = {
      id: nextId(this.docs),
      code: String(data.code).toUpperCase(),
      title: data.title,
      processId: data.processId,
      version: '0.1',
      status: 'rascunho',
      approvedAt: null,
      approverId: data.approverId,
      reviewEveryMonths: data.reviewEveryMonths,
      lastReviewAt: isoNow(),
      summary: data.summary,
      history: [],
    };
    this.docs.unshift(doc);
    return doc;
  },
  submitDoc(id) {
    const doc = this.docs.find((d) => d.id === id);
    if (doc) doc.status = 'em-aprovacao';
  },
  /**
   * Aprovar publica a versão seguinte: a anterior sai de circulação e vai
   * para o histórico marcada como substituída. Nada some.
   */
  approveDoc(id, approverId) {
    const doc = this.docs.find((d) => d.id === id);
    if (!doc) return { ok: false, reason: 'notFound' };
    if (doc.status === 'obsoleto') return { ok: false, reason: 'obsolete' };
    const version = QUQ.bumpVersion(doc.version);
    const now = isoNow();
    doc.history.unshift({
      version: doc.version,
      at: doc.approvedAt ?? doc.lastReviewAt,
      note: 'Obsoleta — substituída pela versão ' + version + '.',
    });
    doc.version = version;
    doc.status = 'vigente';
    doc.approvedAt = now;
    doc.approverId = approverId;
    doc.lastReviewAt = now;
    return { ok: true };
  },
  /** Revisão periódica sem alteração: reinicia a contagem, mantém a versão. */
  reviewDoc(id) {
    const doc = this.docs.find((d) => d.id === id);
    if (doc) doc.lastReviewAt = isoNow();
  },
  obsoleteDoc(id) {
    const doc = this.docs.find((d) => d.id === id);
    if (doc) doc.status = 'obsoleto';
  },
  removeDoc(id) {
    this.docs = this.docs.filter((d) => d.id !== id);
  },

  // ---- Indicadores ----
  /** Lançar medição: o mês repetido substitui, e a série guarda 12 meses. */
  addMeasure(indicatorId, month, value) {
    const indicator = this.indicators.find((i) => i.id === indicatorId);
    if (!indicator) return;
    const rest = indicator.series.filter((p) => p.month !== month);
    indicator.series = [...rest, { month, value }].sort((a, b) => a.month.localeCompare(b.month)).slice(-12);
  },
  updateIndicator(id, patch) {
    const indicator = this.indicators.find((i) => i.id === id);
    if (indicator) Object.assign(indicator, patch);
  },

  // ---- Treinamentos e pessoas ----
  registerTraining(personId, trainingId, doneAt) {
    const person = this.people.find((p) => p.id === personId);
    if (!person) return;
    const rest = person.trainings.filter((t) => t.trainingId !== trainingId);
    person.trainings = [...rest, { trainingId, doneAt }];
  },
  addTraining(data) {
    const training = { id: nextId(this.trainings), ...data, roleIds: [...data.roleIds] };
    this.trainings.push(training);
    return training;
  },
  updateTraining(id, patch) {
    const training = this.trainings.find((t) => t.id === id);
    if (training) Object.assign(training, patch);
  },
  removeTraining(id) {
    this.trainings = this.trainings.filter((t) => t.id !== id);
    for (const p of this.people) p.trainings = p.trainings.filter((t) => t.trainingId !== id);
  },
  updatePerson(id, patch) {
    const person = this.people.find((p) => p.id === id);
    if (person) Object.assign(person, patch);
  },

  // ---- Configurações ----
  addProcess(data) {
    const id = nextId(this.processes);
    const process = {
      id,
      slug: QUQ.slugify(data.name) || 'processo-' + id,
      name: data.name,
      ownerId: data.ownerId,
      color: data.color,
      icon: data.icon,
      description: data.description,
    };
    this.processes.push(process);
    return process;
  },
  updateProcess(id, patch) {
    const process = this.processes.find((p) => p.id === id);
    if (process) Object.assign(process, patch);
  },
  removeProcess(id) {
    this.processes = this.processes.filter((p) => p.id !== id);
  },
  updateOrganization(patch) {
    Object.assign(this.organization, patch);
  },
  reset() {
    Object.assign(this, seedQms());
  },

  // ---- Atalhos derivados usados pelas telas ----
  process(id) {
    return QUQ.processById(this.processes, id);
  },
  person(id) {
    return QUQ.personById(this.people, id);
  },
  role(id) {
    return QUQ.roleById(this.roles, id);
  },
  training(id) {
    return QUQ.trainingById(this.trainings, id);
  },
  nc(id) {
    return QUQ.ncById(this.ncs, id);
  },
  ncByRef(ref) {
    return QUQ.ncByRef(this.ncs, ref);
  },
  audit(id) {
    return QUQ.auditById(this.audits, id);
  },
  get openNcsList() {
    return QUQ.openNcs(this.ncs);
  },
  get lateActions() {
    return QUQ.lateActionCount(this.ncs);
  },
  get pendingActionsList() {
    return QUQ.pendingActions(this.ncs);
  },
  get docsToReviewList() {
    return QUQ.docsToReview(this.docs);
  },
});

Alpine.start();
