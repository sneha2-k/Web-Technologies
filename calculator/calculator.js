/**
 * EXERCISE 5 - Scientific Calculator
 * Student Name: Sneha Kannanugo
 * University: Jain University
 * Year: 2nd Year
 */

// ─── Display Reference ─────────────────────────────────────────────
const display = {
    expression: null,
    result: null
};

let currentInput   = '';
let previousInput  = '';
let operator       = '';
let resultShown    = false;
let memory         = 0;
let angleMode      = 'DEG';
let history        = [];

// ─── Initialize ────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    display.expression = document.getElementById('calc-expression');
    display.result     = document.getElementById('calc-result');
    updateDisplay();

    document.addEventListener('keydown', handleKeyboard);
});

// ─── Display Update ────────────────────────────────────────────────
function updateDisplay() {
    if (!display.result) return;

    display.result.value = currentInput || '0';
    display.expression.value = previousInput
        ? previousInput + ' ' + operator
        : '';
}

// ─── Button Press ──────────────────────────────────────────────────
function pressKey(val) {
    if (resultShown && /[\d.]/.test(val)) {
        currentInput = '';
        resultShown = false;
    }

    if (val === '.') {
        if (currentInput.includes('.')) return;
        if (!currentInput) currentInput = '0';
    }

    currentInput += val;
    updateDisplay();
}

// ─── Operator ──────────────────────────────────────────────────────
function setOperator(op) {
    if (!currentInput && !previousInput) return;

    if (previousInput && currentInput) {
        calculate();
    }

    operator = op;
    previousInput = currentInput || previousInput;
    currentInput = '';
    updateDisplay();
}

// ─── Calculate ─────────────────────────────────────────────────────
function calculate() {
    if (!previousInput || !currentInput) return;

    const a = parseFloat(previousInput);
    const b = parseFloat(currentInput);
    let result;

    switch (operator) {
        case '+': result = a + b; break;
        case '−': result = a - b; break;
        case '×': result = a * b; break;
        case '÷':
            if (b === 0) return showError('Division by Zero!');
            result = a / b;
            break;
        case 'xʸ': result = Math.pow(a, b); break;
        case 'ʸ√x': result = Math.pow(a, 1 / b); break;
        case 'mod': result = a % b; break;
        case 'EE': result = a * Math.pow(10, b); break;
        default: return;
    }

    history.push({
        expr: `${previousInput} ${operator} ${currentInput}`,
        result: formatResult(result)
    });

    currentInput = formatResult(result);
    previousInput = '';
    operator = '';
    resultShown = true;

    updateDisplay();
}

// ─── Scientific Functions ──────────────────────────────────────────
function applyFunction(fn) {
    const x = parseFloat(currentInput) || 0;

    const toRad = v => angleMode === 'DEG' ? (v * Math.PI / 180) : v;
    const toDeg = v => angleMode === 'DEG' ? (v * 180 / Math.PI) : v;

    let result;

    switch (fn) {
        case 'sin': result = Math.sin(toRad(x)); break;
        case 'cos': result = Math.cos(toRad(x)); break;
        case 'tan':
            if (Math.abs(Math.cos(toRad(x))) < 1e-10) return showError('Undefined!');
            result = Math.tan(toRad(x));
            break;

        case 'asin':
        case 'acos':
            if (x < -1 || x > 1) return showError('Domain Error!');
            result = fn === 'asin'
                ? toDeg(Math.asin(x))
                : toDeg(Math.acos(x));
            break;

        case 'atan': result = toDeg(Math.atan(x)); break;

        case 'log':
            if (x <= 0) return showError('Domain Error!');
            result = Math.log10(x);
            break;

        case 'ln':
            if (x <= 0) return showError('Domain Error!');
            result = Math.log(x);
            break;

        case 'sqrt':
            if (x < 0) return showError('Domain Error!');
            result = Math.sqrt(x);
            break;

        case 'cbrt': result = Math.cbrt(x); break;
        case 'x2': result = x * x; break;
        case 'x3': result = x * x * x; break;

        case '1/x':
            if (x === 0) return showError('Division by Zero!');
            result = 1 / x;
            break;

        case 'fact':
            if (x < 0 || !Number.isInteger(x)) return showError('Invalid!');
            result = factorial(x);
            break;

        case 'abs': result = Math.abs(x); break;
        case 'exp': result = Math.exp(x); break;
        case '10x': result = Math.pow(10, x); break;
        case '2x': result = Math.pow(2, x); break;
        case 'negate': result = -x; break;
        case 'percent': result = x / 100; break;

        default: return;
    }

    history.push({ expr: `${fn}(${x})`, result: formatResult(result) });

    currentInput = formatResult(result);
    resultShown = true;
    updateDisplay();
}

// ─── Memory ────────────────────────────────────────────────────────
function memStore()  { memory = parseFloat(currentInput) || 0; }
function memRecall() { currentInput = String(memory); updateDisplay(); }
function memClear()  { memory = 0; }
function memAdd()    { memory += parseFloat(currentInput) || 0; }
function memSub()    { memory -= parseFloat(currentInput) || 0; }

// ─── Clear / Backspace ─────────────────────────────────────────────
function clearAll() {
    currentInput = '';
    previousInput = '';
    operator = '';
    resultShown = false;
    updateDisplay();
}

function clearEntry() {
    currentInput = '';
    updateDisplay();
}

function backspace() {
    currentInput = currentInput.slice(0, -1);
    updateDisplay();
}

// ─── Angle Toggle ──────────────────────────────────────────────────
function toggleAngle() {
    angleMode = angleMode === 'DEG' ? 'RAD' : 'DEG';
    document.getElementById('angle-btn').textContent = angleMode;
}

// ─── History ───────────────────────────────────────────────────────
function showHistory() {
    const box = document.getElementById('calc-history');
    if (!box) return;

    box.innerHTML = history.length
        ? history.map(h => `<div>${h.expr} = <b>${h.result}</b></div>`).join('')
        : 'No history';

    box.style.display = box.style.display === 'none' ? 'block' : 'none';
}

function clearHistory() {
    history = [];
    document.getElementById('calc-history').innerHTML = '';
}

// ─── Helpers ───────────────────────────────────────────────────────
function factorial(n) {
    if (n > 20) return Infinity;
    return n <= 1 ? 1 : n * factorial(n - 1);
}

function formatResult(val) {
    if (!isFinite(val)) return 'Error';
    return parseFloat(val.toPrecision(10)).toString();
}

function showError(msg) {
    currentInput = msg;
    updateDisplay();
    setTimeout(clearEntry, 1500);
}

// ─── Keyboard Support ──────────────────────────────────────────────
function handleKeyboard(e) {
    const key = e.key;

    if (/[0-9]/.test(key)) pressKey(key);
    else if (key === '.') pressKey('.');
    else if (key === '+') setOperator('+');
    else if (key === '-') setOperator('−');
    else if (key === '*') setOperator('×');
    else if (key === '/') { e.preventDefault(); setOperator('÷'); }
    else if (key === 'Enter' || key === '=') calculate();
    else if (key === 'Backspace') backspace();
    else if (key === 'Escape') clearAll();
    else if (key === '%') applyFunction('percent');
}