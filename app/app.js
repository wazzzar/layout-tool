
let viewiFrame = document.querySelector('#view #frame');
viewiFrame.setWidth = (width, dem = 'px') => {
    viewiFrame.style.width = width+dem;
};

let componentsBlock = document.querySelector('#components');
let componentsViewButtons = document.querySelectorAll('.component-select__button');
componentsViewButtons.forEach((el) => {
    el.addEventListener('click', (event) => {
        componentsBlock.classList.toggle('auto-hide');
        el.innerText = componentsBlock.classList.contains('auto-hide') ? 'Компоненты' : 'Скрыть';
    }, false);
});

let componentListFolders = document.querySelectorAll('.components-list__item.folder');
componentListFolders.forEach(el => {
    el.addEventListener('click', (evt) => {
        evt.stopPropagation();
        el.dataset.state = el.dataset.state === 'open' ? 'close':'open';
    });
});

let componentsLinks = document.querySelectorAll('.components-list__link');
componentsLinks.forEach((el) => {
    el.addEventListener('click', (evt) => {
        evt.preventDefault();
        evt.stopPropagation();
        componentsBlock.querySelector('.components-list__link.active')?.classList.remove('active');
        el.classList.add('active');
        //if ( viewiFrame.type === 'iframe' ){
            viewiFrame.src = el.href;
        //}
        /*if ( viewiFrame.type === 'div' ){
            let xhr = new XMLHttpRequest();
            xhr.open("GET", el.href);
            xhr.onloadend = () => viewiFrame.innerHTML = xhr.response;
            xhr.send();
        }*/
    }, false);
});

let widthValue = document.querySelector('#width-slider__value');
widthValue.setValue = (value) => {
    widthValue.innerHTML = value;
};
let widthRange = document.querySelector('#width-slider__range');
widthRange.setValue = (value) => {
    widthRange.value = value;
    widthValue.setValue(value);
};
let initialWidth = 1440;

widthRange.addEventListener('input', (evt) => {
    document.querySelector('.width-select__button.active')?.classList.remove('active');
    document.querySelector(`.width-select__button[data-width='${widthRange.value}']`)?.classList.add('active');
    widthValue.setValue(widthRange.value);
    viewiFrame.setWidth(widthRange.value);
}, false);

let widthButtonsBlock = document.querySelector('.width-select');
let widthButtons = widthButtonsBlock.querySelectorAll('.width-select__button');
widthButtons.forEach((el) => {
    el.addEventListener('click', (evt) => {
        widthRange.setValue(el.innerHTML);
        viewiFrame.setWidth(el.innerHTML);
        widthButtonsBlock.querySelector('.active')?.classList.remove('active');
        el.classList.add('active');
    }, false);
});

let add_item_btn = document.querySelectorAll('.add_item_btn');
add_item_btn.forEach((el) => {
    el.addEventListener('click', (evt) => {
        evt.stopPropagation();
        document.querySelector(`li[data-id='${el.parentElement.parentElement.dataset.id}']`)
            .classList.remove('auto-hide');
    }, false);
});

const saveState = () => {
    let state = {
        'componentsOpen': !componentsBlock.classList.contains('auto-hide'),
        'activeComponent': document.querySelector('.components-list__link.active')?.dataset.id,
        'iframeWidth': widthRange.value
    };
    componentListFolders.forEach(el => {
        state[el.dataset.id] = el.dataset.state;
    });
    localStorage.setItem('state', JSON.stringify(state));
}
const loadState = () => {
    let state = JSON.parse(localStorage.getItem('state'));

    componentListFolders.forEach(el => {
        if (state[el.dataset.id] !== undefined) el.dataset.state = state[el.dataset.id];
    });

    let activeComponent = state.activeComponent;
    if (activeComponent){
        let el = document.querySelector(`.components-list__link[data-id='${activeComponent}']`);
        el?.classList.add('active');
        viewiFrame.src = el ? el.href : '/app/index.html';
    }

    widthRange.value = state.iframeWidth || initialWidth;
    widthRange.dispatchEvent(new Event('input'));

    let componentsOpen = state.componentsOpen;
    componentsOpen ? componentsBlock.classList.remove('auto-hide') : componentsBlock.classList.add('auto-hide');
    componentsViewButtons.forEach((el) => {
        el.innerText = componentsBlock.classList.contains('auto-hide') ? 'Компоненты' : 'Скрыть';
    });
}

window.addEventListener('beforeunload', () => {
    saveState();
});

window.addEventListener('load', () => {
    loadState();
});