
function calculate(operation) {

    const num1 = parseFloat(document.getElementById('num1').value);
    const num2 = parseFloat(document.getElementById('num2').value);

    let result = 0;

    switch (operation) {

        case 'sum':
            result = num1 + num2;
            break;

        case 'product':
            result = num1 * num2;
            break;

        case 'difference':
            result = num1 - num2;
            break;

        case 'quotient':
            if (num2 !== 0) {
                result = num1 / num2;
            } else {
                alert("Cannot divide by zero");
                return;
            }
            break;

        case 'remainder':
            result = num1 % num2;
            break;

        case 'power':
            result = Math.pow(num1, num2);
            break;

        case 'square':
            result = Math.pow(num1, 2);
            break;

        case 'sqrt':
            if (num1 >= 0) {
                result = Math.sqrt(num1);
            } else {
                alert("Cannot take the square root of a negative number");
                return;
            }
            break;

        default:
            alert("Invalid operation");
            return;
    }

    document.getElementById('result').textContent = result;
}
