const calculatorHTML = `
<div class="modal fade" id="calculatorModal" tabindex="-1" aria-labelledby="calculatorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="calculatorModalLabel">Scientific Calculator</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer;">X</button>
      </div>

      <div class="modal-body">
        <input type="text" class="form-control text-end mb-3" id="calc-display" readonly>

        <div class="container">
          <div class="row g-1">
            <button class="btn btn-secondary col" id="toggle-mode">Rad</button>
            <button class="btn btn-secondary col" data-value="(">(</button>
            <button class="btn btn-secondary col" data-value=")">)</button>
            <button class="btn btn-secondary col" data-value="1/(">(1/x)</button>
          </div>
          <div class="row g-1 mt-1">
            <button class="btn btn-secondary col" data-value="sin(">sin</button>
            <button class="btn btn-secondary col" data-value="cos(">cos</button>
            <button class="btn btn-secondary col" data-value="tan(">tan</button>
            <button class="btn btn-secondary col" data-value="sqrt(">√</button>
          </div>
          <div class="row g-1 mt-1">
            <button class="btn btn-secondary col" data-value="log(">log</button>
            <button class="btn btn-secondary col" data-value="Math.PI">π</button>
            <button class="btn btn-secondary col" data-value="Math.E">e</button>
            <button class="btn btn-secondary col" data-value="^">xʸ</button>
          </div>
          <div class="row g-1 mt-1">
            <button class="btn btn-secondary col" data-value="7">7</button>
            <button class="btn btn-secondary col" data-value="8">8</button>
            <button class="btn btn-secondary col" data-value="9">9</button>
            <button class="btn btn-secondary col" data-value="/">/</button>
          </div>
          <div class="row g-1 mt-1">
            <button class="btn btn-secondary col" data-value="4">4</button>
            <button class="btn btn-secondary col" data-value="5">5</button>
            <button class="btn btn-secondary col" data-value="6">6</button>
            <button class="btn btn-secondary col" data-value="*">*</button>
          </div>
          <div class="row g-1 mt-1">
            <button class="btn btn-secondary col" data-value="1">1</button>
            <button class="btn btn-secondary col" data-value="2">2</button>
            <button class="btn btn-secondary col" data-value="3">3</button>
            <button class="btn btn-secondary col" data-value="-">-</button>
          </div>
          <div class="row g-1 mt-1">
            <button class="btn btn-secondary col" data-value="0">0</button>
            <button class="btn btn-secondary col" data-value=".">.</button>
            <button class="btn btn-secondary col" data-value="+">+</button>
            <button class="btn btn-warning col" id="calc-clear">C</button>
          </div>
          <div class="row g-1 mt-1">
            <button class="btn btn-secondary col" id="calc-derivative">d/dx</button>
            <button class="btn btn-secondary col" id="calc-factorial">x!</button>
            <button class="btn btn-success col" id="calc-equal">=</button>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>
`;

let radMode = true;

$('#calculator').on('click', function () {
  if (!$('#calculatorModal').length) {
    $('body').append(calculatorHTML);
    $('#calculatorModal').modal('show');
    makeDraggable();

    let display = $('#calc-display');
    let expression = '';

    $(document).on('click', '[data-value]', function () {
      let val = $(this).data('value');
      if (val === '^') {
        expression += '**';
      } else if (val === '1/(') {
        expression += '1/(';
      } else {
        expression += val;
      }
      display.val(expression);
    });

    $('#calc-clear').on('click', function () {
      expression = '';
      display.val('');
    });

    $('#toggle-mode').on('click', function () {
      radMode = !radMode;
      $(this).text(radMode ? 'Rad' : 'Deg');
    });

    $('#calc-equal').on('click', function () {
      calculate(expression, display);
      expression = display.val();
    });

    $('#calc-factorial').on('click', function () {
      try {
        let num = eval(expression);
        if (num < 0 || parseInt(num) !== num) {
          display.val('Error');
          expression = '';
          return;
        }
        let result = factorial(num);
        expression = result.toString();
        display.val(result);
      } catch (e) {
        display.val('Error');
        expression = '';
      }
    });

    $('#calc-derivative').on('click', function () {
      try {
        let x = eval(expression);
        let derivative = numericDerivative(expression, x);
        display.val(derivative);
        expression = derivative.toString();
      } catch (e) {
        display.val('Error');
        expression = '';
      }
    });

    $('#calculatorModal').on('hidden.bs.modal', function () {
      $(this).remove();
    });
  } else {
    $('#calculatorModal').modal('show');
  }
});

// Evaluation logic
function calculate(expression, display) {
  try {
    let evalExp = expression
      .replace(/sin\(/g, radMode ? 'Math.sin(' : 'degToRad(Math.sin,')
      .replace(/cos\(/g, radMode ? 'Math.cos(' : 'degToRad(Math.cos,')
      .replace(/tan\(/g, radMode ? 'Math.tan(' : 'degToRad(Math.tan,')
      .replace(/sqrt\(/g, 'Math.sqrt(')
      .replace(/log\(/g, 'Math.log10(');

    let result = eval(evalExp);
    display.val(result);
  } catch (e) {
    display.val('Error');
  }
}

function factorial(n) {
  if (n === 0 || n === 1) return 1;
  return n * factorial(n - 1);
}

function degToRad(func, x) {
  return func(x * Math.PI / 180);
}

// Numeric derivative using finite difference
function numericDerivative(expr, x) {
  const h = 1e-5;
  const f = (xVal) => {
    let e = expr.replace(/x/g, `(${xVal})`);
    let evalExp = e
      .replace(/sin\(/g, radMode ? 'Math.sin(' : 'degToRad(Math.sin,')
      .replace(/cos\(/g, radMode ? 'Math.cos(' : 'degToRad(Math.cos,')
      .replace(/tan\(/g, radMode ? 'Math.tan(' : 'degToRad(Math.tan,')
      .replace(/sqrt\(/g, 'Math.sqrt(')
      .replace(/log\(/g, 'Math.log10(');
    return eval(evalExp);
  };
  return ((f(x + h) - f(x - h)) / (2 * h)).toFixed(5);
}

// Draggable functionality
function makeDraggable() {
  let modal = $('.modal-dialog');
  let header = $('.modal-header');

  let isDragging = false, startX, startY;

  header.on('mousedown', function (e) {
    isDragging = true;
    startX = e.clientX - modal.offset().left;
    startY = e.clientY - modal.offset().top;
    $(document).on('mousemove', drag);
  });

  $(document).on('mouseup', function () {
    isDragging = false;
    $(document).off('mousemove', drag);
  });

  function drag(e) {
    if (isDragging) {
      modal.offset({
        top: e.clientY - startY,
        left: e.clientX - startX
      });
    }
  }
}

$(document).on('click', '.btn-close', function() {
  $('#calculatorModal').modal('hide');
});