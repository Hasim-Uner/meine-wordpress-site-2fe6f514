(function () {
    function initContactForm() {
        var form = document.querySelector('[data-contact-form]');

        if (!form || typeof window.fetch !== 'function') {
            return;
        }

        var feedback = form.querySelector('[data-contact-feedback]');
        var submitButton = form.querySelector('[data-contact-submit]');
        var endpoint = window.NexusContactConfig && window.NexusContactConfig.restEndpoint;
        var typeInputs = form.querySelectorAll('[data-contact-type-input]');

        // Meldet den Verlauf an contact-events.js (anonyme Tageszaehler, nur
        // auf /kontakt/ geladen). Ohne Zuhoerer passiert nichts; Messung darf
        // das Formular nie blockieren.
        function emitContactFlow(name) {
            try {
                window.dispatchEvent(new CustomEvent('nexus:contact-form', { detail: { event: name } }));
            } catch (error) {}
        }
        var focusSelect = form.querySelector('[data-contact-focus-select]');
        var focusLabel = form.querySelector('[data-contact-focus-label]');
        var focusHelp = form.querySelector('[data-contact-focus-help]');
        var timelineField = form.querySelector('[data-contact-context-field="timeline"]');
        var timelineSelect = form.querySelector('[data-contact-timeline-select]');
        var timelineLabel = form.querySelector('[data-contact-timeline-label]');
        var budgetField = form.querySelector('[data-contact-context-field="budget"]');
        var messageLabel = form.querySelector('[data-contact-message-label]');
        var messageHelp = form.querySelector('[data-contact-message-help]');
        var messageField = form.querySelector('[data-contact-message]');
        var scopedMessagePlaceholder = messageField && messageField.hasAttribute('data-contact-message-placeholder')
            ? messageField.getAttribute('data-contact-message-placeholder')
            : null;
        // Ersteinschaetzung (/kontakt/?focus=ersteinschaetzung): das Template
        // markiert die URL als Pflicht und die Nachricht als optionalen Satz.
        // Texte kommen aus dem Template (Kanon), nicht aus diesem Skript. Ohne
        // die Markierungen verhaelt sich das Formular wie bisher.
        var websiteField = form.querySelector('[data-contact-website]');
        var messageOptional = !!(messageField && messageField.hasAttribute('data-contact-message-optional'));
        var errorSummary = document.querySelector('[data-contact-error-summary]');
        var errorList = document.querySelector('[data-contact-error-list]');
        var intentFieldset = form.querySelector('[data-contact-intent]');
        var typeStatusBar = document.querySelector('[data-contact-type-status]');
        var typeExpandBtn = document.querySelector('[data-contact-type-expand]');
        var currentSubmitLabel = submitButton ? submitButton.textContent : '';
        var scopedSubmitLabel = submitButton && submitButton.hasAttribute('data-contact-submit-label')
            ? submitButton.getAttribute('data-contact-submit-label').trim()
            : '';
        var projectFocusCopy = null;
        try {
            if (form.hasAttribute('data-contact-focus-copy')) {
                projectFocusCopy = JSON.parse(form.getAttribute('data-contact-focus-copy'));
            }
        } catch (error) {
            // Older or incomplete cached markup keeps its original form copy.
            projectFocusCopy = null;
        }
        var flowSteps = Array.prototype.slice.call(form.querySelectorAll('[data-contact-step]'));
        var flowNextButton = form.querySelector('[data-contact-next]');
        var flowPrevButton = form.querySelector('[data-contact-prev]');
        var flowStepLabel = form.querySelector('[data-contact-step-label]');
        var flowProgressValue = form.querySelector('[data-contact-progress-value]');
        var motionPage = form.closest('[data-motion-page]');
        var scrollBehavior = motionPage ? 'instant' : 'smooth';
        var flowProgressFill = form.querySelector('[data-contact-progress-fill]');
        var currentFlowIndex = 0;
        var contactAutoAdvanceTimer = 0;
        var CONTACT_AUTO_ADVANCE_DELAY = 180;
        var isSubmitting = false;

        if (!endpoint) {
            return;
        }

        // Herkunft bleibt bis zum Absenden leer. utm_source behält den
        // bestehenden Transportnamen ads_source für CRM und interne Mail.
        var paramMap = {
            'utm_source': 'ads_source',
            'ads_source': 'ads_source',
            'keyword': 'ads_keyword',
            'ads_keyword': 'ads_keyword',
            'utm_medium': 'utm_medium',
            'utm_campaign': 'utm_campaign',
            'gclid': 'gclid',
            'matchtype': 'matchtype'
        };

        var topics = form.querySelector('[data-contact-topics]');
        var answers = form.querySelector('[data-contact-answers]');
        var question = form.querySelector('[data-contact-question]');
        var summary = form.querySelector('[data-contact-summary]');
        var originalQuestion = question && question.textContent;
        var questions = {};
        var renderedFocus = null;
        var selectedAnswer = '';

        // Ältere Seiten und die eigenständige SST-Anfrage nutzen weiterhin Freitext.
        if (answers) {
            try {
                questions = JSON.parse(answers.dataset.contactAnswers) || {};
            } catch (error) {
                questions = {};
            }
        }

        function briefing() {
            var text = messageField ? messageField.value.trim() : '';
            return selectedAnswer ? (question.textContent + ' ' + selectedAnswer + '\n' + text).trim() : text;
        }

        function chooseAnswer(value) {
            selectedAnswer = value;
            answers.querySelectorAll('button').forEach(function (button) {
                button.setAttribute('aria-pressed', String(button.value === value));
            });
            messageField.required = !value;
            messageField.minLength = value ? 0 : typeContent[getSelectedType()].messageMinlength;
            var hint = form.querySelector('[data-contact-mode]');
            if (hint) hint.textContent = value ? 'Ergänzung optional' : 'Alternativ als Text';
        }

        function syncBriefing(content) {
            if (!answers || !question || !focusSelect) return;
            var focus = focusSelect.value;
            var prompt = questions[focus];
            if (renderedFocus !== focus) {
                renderedFocus = focus;
                selectedAnswer = '';
                answers.replaceChildren();
                question.textContent = prompt ? prompt[0] : originalQuestion;
                answers.hidden = !prompt;
                if (prompt) {
                    prompt[1].forEach(function (label) {
                        var button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'contact-choice';
                        button.value = label;
                        button.textContent = label;
                        button.addEventListener('click', function () {
                            clearFieldErrors();
                            chooseAnswer(selectedAnswer === label ? '' : label);
                        });
                        answers.appendChild(button);
                    });
                }
            }
            var mode = form.querySelector('[data-contact-mode]');
            if (mode) mode.hidden = !prompt;
            if (prompt) {
                chooseAnswer(selectedAnswer);
            } else {
                messageField.required = true;
                messageLabel.textContent = content.messageLabel;
            }
        }

        // Interne Einstiege behalten nur die bekannten Kampagnenparameter.
        form.querySelectorAll('[data-contact-link]').forEach(function (link) {
            var target = new URL(link.href);
            var current = new URLSearchParams(window.location.search);
            Object.keys(paramMap).forEach(function (key) {
                if (current.has(key)) target.searchParams.set(key, current.get(key));
            });
            link.href = target.href;
        });

        // ── Auto-scroll to form when type/focus is in URL ──
        if (document.querySelector('[data-contact-autoscroll]')) {
            var formPanel = document.getElementById('kontakt-form');
            if (formPanel) {
                requestAnimationFrame(function () {
                    formPanel.scrollIntoView({ behavior: scrollBehavior, block: 'start' });
                });
            }
        }

        // ── Type status bar toggle (scoped landing) ──
        if (typeExpandBtn && intentFieldset) {
            typeExpandBtn.addEventListener('click', function () {
                if (isSubmitting) return;
                var typeStep = form.querySelector('[data-contact-step="type"]');
                intentFieldset.classList.remove('contact-intent--collapsed');
                typeExpandBtn.setAttribute('aria-expanded', 'true');

                if (typeStep) {
                    typeStep.setAttribute('data-contact-step-skip', 'false');
                }

                if (typeStatusBar) {
                    typeStatusBar.classList.add('is-hidden');
                }

                setContactFlowStep(0, { focus: true });
            });
        }

        // ── Type content definitions ──
        var typeContent = {
            audit: {
                focusLabel: 'Was soll zuerst diagnostiziert werden?',
                focusHelp: 'Wählen Sie die Fläche, auf der aktuell die größte Unklarheit liegt.',
                messageLabel: 'Kurzbeschreibung',
                messageHelp: 'Welche URL ist relevant? Was ist unklar? Welches Ergebnis wünschen Sie sich?',
                messagePlaceholder: '1. Seite: Welche URL ist relevant?\n2. Unklarheit: Was bremst gerade?\n3. Ziel: Was soll sich verbessern?',
                submitLabel: 'Marktcheck mit Fit-Entscheid starten',
                messageMinlength: 24,
                timelineLabel: 'Zeitfenster',
                showTimeline: false,
                showBudget: false
            },
            analysis: {
                focusLabel: 'Was soll an der Website analysiert werden?',
                focusHelp: 'Wählen Sie den Bereich, in dem aktuell die größte Unklarheit liegt.',
                messageLabel: 'Kurzbeschreibung',
                messageHelp: 'Welche URL ist relevant? Was bremst gerade? Welche Entscheidung soll die Analyse erleichtern?',
                messagePlaceholder: '1. Seite: Welche URL ist relevant?\n2. Hürde: Was bremst gerade?\n3. Ziel: Welche Entscheidung soll danach leichter werden?',
                submitLabel: 'Website-Analyse anfragen',
                messageMinlength: 24,
                timelineLabel: 'Zeitfenster',
                showTimeline: true,
                showBudget: false
            },
            project: {
                focusLabel: 'Vorhaben',
                focusHelp: 'Wählen Sie, was Ihrem Vorhaben am nächsten kommt.',
                messageLabel: 'Kurzbeschreibung',
                messageHelp: 'Was möchten Sie klären? Ein oder zwei Sätze genügen.',
                messagePlaceholder: 'Wir bekommen zu wenige passende Anfragen und wissen nicht, woran es liegt.',
                submitLabel: 'Projekt anfragen',
                messageMinlength: 24,
                timelineLabel: 'Zeitfenster',
                showTimeline: true,
                showBudget: true
            },
            implementation: {
                focusLabel: 'Was soll umgesetzt oder korrigiert werden?',
                focusHelp: 'Wählen Sie den Hebel, der fachlich am nächsten an Ihrem Umsetzungsbedarf liegt.',
                messageLabel: 'Kurzbeschreibung',
                messageHelp: 'Was ist das Ziel? Was ist die aktuelle Hürde? Welches Ergebnis wünschen Sie sich?',
                messagePlaceholder: '1. Ziel: Was soll erreicht werden?\n2. Hürde: Was steht aktuell im Weg?\n3. Ergebnis: Was soll sich konkret verbessern?',
                submitLabel: 'Umsetzung anfragen',
                messageMinlength: 24,
                timelineLabel: 'Zeitfenster',
                showTimeline: true,
                showBudget: true
            },
            ongoing: {
                focusLabel: 'Was soll laufend weiterentwickelt werden?',
                focusHelp: 'Wählen Sie den Bereich, der dauerhaft sauber betreut oder weiterentwickelt werden soll.',
                messageLabel: 'Kurzbeschreibung',
                messageHelp: 'Welche Themen laufen bereits und wo soll laufend mehr Klarheit, Stabilität oder Wirkung entstehen?',
                messagePlaceholder: '1. System: Was läuft bereits?\n2. Engpass: Was blockiert oder kostet gerade Wirkung?\n3. Weiterentwicklung: Was soll planbar besser werden?',
                submitLabel: 'Weiterentwicklung anfragen',
                messageMinlength: 24,
                timelineLabel: 'Zeitfenster',
                showTimeline: true,
                showBudget: true
            },
            general: {
                focusLabel: 'Worum geht es?',
                focusHelp: 'Wählen Sie den Bereich, damit das Anliegen direkt passend eingeordnet werden kann.',
                messageLabel: 'Ihre Frage oder Nachricht',
                messageHelp: 'Schildern Sie kurz Ihre Frage, Anfrage oder den Anlass.',
                messagePlaceholder: 'Worum geht es und welche Rückmeldung wäre hilfreich?',
                submitLabel: 'Anfrage senden',
                messageMinlength: 18,
                timelineLabel: 'Zeitfenster',
                showTimeline: false,
                showBudget: false
            },
            // Kurzformular: Thema, Nachricht und Zeitfenster gibt es dort nicht; die
            // Texte stehen im Template (Kanon). Der Eintrag verhindert den
            // Rueckfall auf die Marktcheck-Texte.
            ersteinschaetzung: {
                focusLabel: '',
                focusHelp: '',
                messageLabel: '',
                messageHelp: '',
                messagePlaceholder: '',
                submitLabel: '',
                messageMinlength: 0,
                timelineLabel: 'Zeitfenster',
                showTimeline: false,
                showBudget: false
            },
            client: {
                focusLabel: 'Wobei kann ich unterstützen?',
                focusHelp: 'Wählen Sie den Bereich, damit Priorisierung und Rückmeldung direkt anschließen können.',
                messageLabel: 'Kurzbeschreibung',
                messageHelp: 'Beschreiben Sie kurz Status, Blocker oder die nächste Entscheidung.',
                messagePlaceholder: 'Worum geht es gerade, was blockiert und was soll als Nächstes entschieden werden?',
                submitLabel: 'Kundenanliegen senden',
                messageMinlength: 24,
                timelineLabel: 'Dringlichkeit',
                showTimeline: true,
                showBudget: false
            }
        };

        // ── Field-level error helpers ──
        var fieldErrorMap = {
            request_type: { label: 'Anfragetyp', errorId: null },
            focus: { label: 'Thema', errorId: 'contact-focus-error' },
            message: { label: 'Nachricht', errorId: 'contact-message-error' },
            website_url: { label: 'Website', errorId: 'contact-website-error' },
            ad_budget: { label: 'Werbebudget', errorId: 'contact-ad_budget-error' },
            name: { label: 'Name', errorId: 'contact-name-error' },
            email: { label: 'E-Mail', errorId: 'contact-email-error' },
            consent: { label: 'Datenschutz', errorId: 'contact-consent-error' }
        };

        function clearFieldErrors() {
            var errorEls = form.querySelectorAll('.contact-field__error');
            Array.prototype.forEach.call(errorEls, function (el) {
                el.textContent = '';
                el.classList.add('is-hidden');
            });

            var invalidEls = form.querySelectorAll('[aria-invalid]');
            Array.prototype.forEach.call(invalidEls, function (el) {
                el.removeAttribute('aria-invalid');
            });

            if (errorSummary) {
                errorSummary.classList.add('is-hidden');
            }
            if (errorList) {
                errorList.innerHTML = '';
            }
        }

        function setFieldError(fieldName, message) {
            var meta = fieldErrorMap[fieldName] || {};

            var errorEl = meta.errorId ? document.getElementById(meta.errorId) : null;
            if (errorEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('is-hidden');
            }

            // Set aria-invalid on the control
            var control = null;
            if (fieldName === 'request_type') {
                control = form.querySelector('[data-contact-type-input]');
            } else if (fieldName === 'consent') {
                control = form.querySelector('input[name="consent"]');
            } else {
                control = form.querySelector('[name="' + fieldName + '"]');
            }

            if (control) {
                control.setAttribute('aria-invalid', 'true');
            }

            emitContactFlow('form_validation_error');
            return control;
        }

        function showErrorSummary(errors) {
            if (!errorSummary || !errorList || !errors.length) {
                return;
            }

            errorList.innerHTML = '';
            errors.forEach(function (err) {
                var li = document.createElement('li');
                var controlId = null;
                if (err.field === 'request_type') {
                    controlId = form.querySelector('[data-contact-type-input]') ? form.querySelector('[data-contact-type-input]').id : null;
                } else if (err.field === 'consent') {
                    controlId = null;
                } else {
                    var ctrl = form.querySelector('[name="' + err.field + '"]');
                    controlId = ctrl ? ctrl.id : null;
                }

                if (controlId) {
                    var link = document.createElement('a');
                    link.href = '#' + controlId;
                    link.textContent = err.message;
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        var target = document.getElementById(controlId);
                        if (target) {
                            target.focus();
                            target.scrollIntoView({ behavior: scrollBehavior, block: 'center' });
                        }
                    });
                    li.appendChild(link);
                } else {
                    li.textContent = err.message;
                }

                errorList.appendChild(li);
            });

            errorSummary.classList.remove('is-hidden');
            errorSummary.scrollIntoView({ behavior: scrollBehavior, block: 'center' });
            errorSummary.focus();
        }

        function isWebsiteMissing() {
            return !!(websiteField && websiteField.required && !websiteField.value.trim());
        }

        function getWebsiteRequiredMessage() {
            return websiteField ? websiteField.getAttribute('data-contact-required-error') || '' : '';
        }

        function setDisplayed(node, isVisible, displayValue) {
            if (!node) {
                return;
            }

            node.hidden = !isVisible;
            node.style.display = isVisible ? (displayValue || '') : 'none';

            if (isVisible) {
                node.removeAttribute('aria-hidden');
            } else {
                node.setAttribute('aria-hidden', 'true');
            }
        }

        function cancelContactAutoAdvance() {
            if (contactAutoAdvanceTimer) {
                window.clearTimeout(contactAutoAdvanceTimer);
                contactAutoAdvanceTimer = 0;
            }
        }

        function getActiveContactFlowSteps() {
            return flowSteps.filter(function (step) {
                return step.getAttribute('data-contact-step-skip') !== 'true';
            });
        }

        function getCurrentContactFlowStep() {
            var activeSteps = getActiveContactFlowSteps();
            return activeSteps[currentFlowIndex] || activeSteps[0] || null;
        }

        function focusContactFlowStep(step) {
            if (!step) {
                return;
            }

            var scrollTarget = form.querySelector('.contact-flow-progress') || step;
            if (scrollTarget && typeof scrollTarget.scrollIntoView === 'function') {
                scrollTarget.scrollIntoView({ block: 'start', behavior: 'instant' });
            }

            var target =
                step.querySelector('.contact-step-head[tabindex]') ||
                step.querySelector('input[type="radio"]:checked') ||
                step.querySelector('select, textarea, input:not([type="hidden"])') ||
                step;

            if (target && typeof target.focus === 'function') {
                target.focus({ preventScroll: true });
            }
        }

        function updateContactFlowUi(options) {
            options = options || {};

            var activeSteps = getActiveContactFlowSteps();
            if (!activeSteps.length) {
                return;
            }

            currentFlowIndex = Math.max(0, Math.min(currentFlowIndex, activeSteps.length - 1));

            flowSteps.forEach(function (step) {
                var isVisibleStep = activeSteps.indexOf(step) !== -1;
                var isActive = isVisibleStep && step === activeSteps[currentFlowIndex];

                setDisplayed(step, isActive);
                step.classList.toggle('is-active', isActive);
                step.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            });

            var currentStep = activeSteps[currentFlowIndex];
            var currentKey = currentStep ? currentStep.getAttribute('data-contact-step') : '';
            var currentLabel = currentStep ? currentStep.getAttribute('data-contact-step-label') : '';
            if (summary && currentKey === 'identity') {
                var topic = focusSelect.selectedOptions[0];
                var timing = timelineSelect && timelineSelect.value ? timelineSelect.selectedOptions[0].textContent : '';
                summary.textContent = [summary.dataset.contactSummary || (topic && topic.textContent), selectedAnswer, timing].filter(Boolean).join(' · ');
                summary.hidden = !summary.textContent;
            }
            if (currentKey) emitContactFlow('step_' + currentKey);
            var total = activeSteps.length;
            var percentage = Math.round(((currentFlowIndex + 1) / total) * 100);
            var isLast = currentFlowIndex >= total - 1;
            // Die Schritte "type" und "focus" schalten normalerweise selbst weiter,
            // ausgeloest vom change-Event. Kommt der Wert aber aus der URL
            // (/kontakt/?type=project&focus=followup_scope), feuert nie ein change:
            // Der Besucher sah ein ausgefuelltes Feld und keinen Weg vorwaerts und
            // musste die Auswahl erst aendern, um weiterzukommen. Liegt schon ein
            // Wert vor, gibt es deshalb den Weiter-Button — sichtbar, korrigierbar,
            // ein Klick.
            var needsManualNext = currentKey === 'message' || (!topics && contactFlowStepHasValue(currentStep));

            if (flowStepLabel) {
                flowStepLabel.textContent = 'Schritt ' + (currentFlowIndex + 1) + ' von ' + total + (currentLabel ? ' - ' + currentLabel : '');
            }

            if (flowProgressValue) {
                flowProgressValue.textContent = percentage + '%';
            }

            if (flowProgressFill) {
                if (motionPage) {
                    flowProgressFill.style.transform = 'scaleX(' + percentage / 100 + ')';
                } else {
                    flowProgressFill.style.width = percentage + '%';
                }
            }

            setDisplayed(flowPrevButton, currentFlowIndex > 0, 'inline-flex');
            setDisplayed(flowNextButton, !isLast && needsManualNext, 'inline-flex');
            setDisplayed(submitButton, isLast, 'inline-flex');

            if (options.focus) {
                focusContactFlowStep(currentStep);
            }
        }

        function setContactFlowStep(index, options) {
            cancelContactAutoAdvance();
            currentFlowIndex = index;
            updateContactFlowUi(options);
        }

        // Hat der Schritt bereits einen Wert? Bewusst getrennt von
        // validateContactFlowStep: die raeumt Fehlermeldungen ab und setzt neue,
        // taugt also nur fuer den Klick auf Weiter, nicht fuer die Frage, wie die
        // Oberflaeche gerade aussehen soll.
        function contactFlowStepHasValue(step) {
            if (!step) {
                return false;
            }

            var stepKey = step.getAttribute('data-contact-step') || '';

            if (stepKey === 'type') {
                var picked = false;
                Array.prototype.forEach.call(typeInputs, function (input) {
                    if (input.checked) picked = true;
                });
                return picked;
            }

            if (stepKey === 'focus') {
                return !!(focusSelect && focusSelect.value);
            }

            return false;
        }

        function validateContactFlowStep(step) {
            clearFieldErrors();
            setFeedback('', '');

            if (!step) {
                return true;
            }

            var stepKey = step.getAttribute('data-contact-step') || '';
            var firstInvalid = null;

            if (stepKey === 'type') {
                var hasType = false;
                Array.prototype.forEach.call(typeInputs, function (input) {
                    if (input.checked) hasType = true;
                });

                if (!hasType) {
                    firstInvalid = setFieldError('request_type', 'Bitte auswählen, worum es geht.');
                }
            } else if (stepKey === 'focus') {
                if (focusSelect && !focusSelect.value) {
                    firstInvalid = setFieldError('focus', 'Bitte ein passendes Thema auswählen.') || focusSelect;
                }
            } else if (stepKey === 'message') {
                var content = typeContent[getSelectedType()];
                var minLength = content ? content.messageMinlength : 24;
                var messageValue = briefing();

                if (isWebsiteMissing()) {
                    firstInvalid = setFieldError('website_url', getWebsiteRequiredMessage()) || websiteField;
                } else if (!messageOptional && (!messageValue || messageValue.length < minLength)) {
                    firstInvalid = setFieldError('message', 'Bitte Ihr Anliegen kurz und konkret beschreiben (mind. ' + minLength + ' Zeichen).') || messageField;
                }
            } else if (stepKey === 'identity') {
                var nameField = form.querySelector('[name="name"]');
                var emailField = form.querySelector('[name="email"]');
                var consentInput = form.querySelector('input[name="consent"]');
                var emailValue = emailField ? emailField.value.trim() : '';

                if (nameField && nameField.required && !nameField.value.trim()) {
                    firstInvalid = setFieldError('name', 'Bitte Ihren Namen angeben.') || nameField;
                } else if (!emailValue || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
                    firstInvalid = setFieldError('email', 'Bitte eine gültige E-Mail-Adresse angeben.') || emailField;
                } else if (consentInput && !consentInput.checked) {
                    firstInvalid = setFieldError('consent', 'Bitte der Verarbeitung Ihrer Nachricht zustimmen.') || consentInput;
                }
            }

            if (firstInvalid && firstInvalid.focus) {
                firstInvalid.focus();
                return false;
            }

            return true;
        }

        function goToNextContactFlowStep() {
            var activeSteps = getActiveContactFlowSteps();
            var currentStep = activeSteps[currentFlowIndex];

            if (!validateContactFlowStep(currentStep)) {
                return;
            }

            if (currentFlowIndex >= activeSteps.length - 1) {
                return;
            }

            setContactFlowStep(currentFlowIndex + 1, { focus: true });
        }

        function showContactFlowStepOf(field) {
            var index = getActiveContactFlowSteps().indexOf(field.closest('[data-contact-step]'));

            if (index !== -1 && index !== currentFlowIndex) {
                setContactFlowStep(index, { focus: true });
            }
        }

        function goToPrevContactFlowStep() {
            if (currentFlowIndex <= 0) {
                return;
            }

            setContactFlowStep(currentFlowIndex - 1, { focus: true });
        }

        function scheduleContactAutoAdvance(expectedStepKey) {
            cancelContactAutoAdvance();

            var currentStep = getCurrentContactFlowStep();
            if (!currentStep || currentStep.getAttribute('data-contact-step') !== expectedStepKey) {
                return;
            }

            contactAutoAdvanceTimer = window.setTimeout(function () {
                contactAutoAdvanceTimer = 0;
                goToNextContactFlowStep();
            }, CONTACT_AUTO_ADVANCE_DELAY);
        }

        function validateForm() {
            clearFieldErrors();
            var errors = [];
            var firstInvalid = null;

            // request_type
            var hasType = false;
            Array.prototype.forEach.call(typeInputs, function (input) {
                if (input.checked) hasType = true;
            });
            if (!hasType) {
                var ctrl = setFieldError('request_type', 'Bitte auswählen, worum es geht.');
                errors.push({ field: 'request_type', message: 'Bitte auswählen, worum es geht.' });
                if (!firstInvalid) firstInvalid = ctrl;
            }

            // focus
            if (focusSelect && !focusSelect.value) {
                var ctrl = setFieldError('focus', 'Bitte ein passendes Thema auswählen.');
                errors.push({ field: 'focus', message: 'Bitte ein passendes Thema auswählen.' });
                if (!firstInvalid) firstInvalid = ctrl || focusSelect;
            } else if (focusSelect) {
                // Combo-Guard: blockt inkompatible Thema/Typ-Kombinationen, falls der
                // Options-Filter (syncFocusOptions) durch Cache/Race umgangen wurde —
                // sonst quittiert das Backend das mit einem stillen invalid_focus_type-400.
                var selectedFocusOption = focusSelect.selectedOptions && focusSelect.selectedOptions[0];
                var allowedTypes = selectedFocusOption ? (selectedFocusOption.getAttribute('data-types') || '').split(',') : [];
                if (allowedTypes.indexOf(getSelectedType()) === -1) {
                    var ctrlCombo = setFieldError('focus', 'Bitte ein Thema wählen, das zu Ihrer Anfrage passt.');
                    errors.push({ field: 'focus', message: 'Bitte ein passendes Thema auswählen.' });
                    if (!firstInvalid) firstInvalid = ctrlCombo || focusSelect;
                }
            }

            // website (Pflicht nur, wo das Template es verlangt)
            if (isWebsiteMissing()) {
                var ctrlWebsite = setFieldError('website_url', getWebsiteRequiredMessage());
                errors.push({ field: 'website_url', message: getWebsiteRequiredMessage() });
                if (!firstInvalid) firstInvalid = ctrlWebsite || websiteField;
            }

            // message
            var messageMinlen = 24;
            var content = typeContent[getSelectedType()];
            if (content) messageMinlen = content.messageMinlength;
            var msgVal = briefing();
            if (!messageOptional && (!msgVal || msgVal.length < messageMinlen)) {
                var ctrl = setFieldError('message', 'Bitte Ihr Anliegen kurz und konkret beschreiben (mind. ' + messageMinlen + ' Zeichen).');
                errors.push({ field: 'message', message: 'Bitte Ihr Anliegen kurz beschreiben.' });
                if (!firstInvalid) firstInvalid = ctrl || messageField;
            }

            // name
            var nameField = form.querySelector('[name="name"]');
            if (nameField && nameField.required && !nameField.value.trim()) {
                var ctrl = setFieldError('name', 'Bitte Ihren Namen angeben.');
                errors.push({ field: 'name', message: 'Bitte Ihren Namen angeben.' });
                if (!firstInvalid) firstInvalid = ctrl || nameField;
            }

            // email
            var emailField = form.querySelector('[name="email"]');
            var emailVal = emailField ? emailField.value.trim() : '';
            if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                var ctrl = setFieldError('email', 'Bitte eine gültige E-Mail-Adresse angeben.');
                errors.push({ field: 'email', message: 'Bitte eine gültige E-Mail-Adresse angeben.' });
                if (!firstInvalid) firstInvalid = ctrl || emailField;
            }

            // consent
            var consentInput = form.querySelector('input[name="consent"]');
            if (consentInput && !consentInput.checked) {
                var ctrl = setFieldError('consent', 'Bitte der Verarbeitung Ihrer Nachricht zustimmen.');
                errors.push({ field: 'consent', message: 'Bitte der Verarbeitung zustimmen.' });
                if (!firstInvalid) firstInvalid = ctrl || consentInput;
            }

            if (errors.length > 0) {
                if (form.hasAttribute('data-contact-dom-error-order')) {
                    var domErrorOrder = {
                        request_type: 0,
                        focus: 1,
                        name: 2,
                        email: 3,
                        message: 4,
                        consent: 5
                    };

                    errors.sort(function (left, right) {
                        var leftOrder = Object.prototype.hasOwnProperty.call(domErrorOrder, left.field) ? domErrorOrder[left.field] : 99;
                        var rightOrder = Object.prototype.hasOwnProperty.call(domErrorOrder, right.field) ? domErrorOrder[right.field] : 99;
                        return leftOrder - rightOrder;
                    });

                    firstInvalid = form.querySelector('[aria-invalid="true"]') || firstInvalid;
                }

                showErrorSummary(errors);
                if (firstInvalid && firstInvalid.focus) {
                    firstInvalid.focus();
                }
                return false;
            }

            return true;
        }

        function setFeedback(message, type) {
            if (!feedback) {
                return;
            }

            feedback.textContent = '';
            feedback.classList.remove('is-error', 'is-success');

            if (message && type === 'success') {
                // Rich success message
                feedback.innerHTML = '';
                var strong = document.createElement('strong');
                strong.textContent = message;
                feedback.appendChild(strong);

                var nextStep = document.createElement('span');
                nextStep.className = 'contact-form__feedback-next';
                nextStep.textContent = 'Nächster Schritt: Prüfen Sie Ihr Postfach für die Bestätigung.';
                feedback.appendChild(nextStep);

                feedback.classList.add('is-success');
                feedback.setAttribute('tabindex', '-1');
                feedback.focus();
            } else if (message) {
                feedback.textContent = message;
                if (type) {
                    feedback.classList.add(type === 'error' ? 'is-error' : 'is-success');
                }
            }
        }

        function setPending(isPending) {
            if (!submitButton) {
                return;
            }

            submitButton.disabled = isPending;
            submitButton.textContent = isPending ? 'Ihre Anfrage wird übermittelt …' : currentSubmitLabel;
            form.setAttribute('aria-busy', isPending ? 'true' : 'false');
        }

        function getPayload() {
            var urlParams = new URLSearchParams(window.location.search);
            var attributionFields = ['landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url', 'ads_source', 'ads_keyword', 'utm_medium', 'utm_campaign', 'gclid', 'matchtype'];

            // Bei Wiederholung aktuelle Werte ermitteln, keine alten Angaben
            // eines fehlgeschlagenen Versuchs oder gecachten Markups übernehmen.
            attributionFields.forEach(function (key) {
                var field = form.elements.namedItem(key);
                if (field) {
                    field.value = '';
                }
            });
            Object.keys(paramMap).forEach(function (urlKey) {
                var value = urlParams.get(urlKey);
                var field = form.elements.namedItem(paramMap[urlKey]);
                if (value && field) {
                    field.value = value;
                }
            });

            var formData = new window.FormData(form);
            var payload = {};

            formData.forEach(function (value, key) {
                payload[key] = typeof value === 'string' ? value.trim() : value;
            });

            if (selectedAnswer) payload.message = briefing();
            payload = mergeSessionAttribution(payload);
            attributionFields.forEach(function (key) {
                var field = form.elements.namedItem(key);
                if (field) {
                    field.value = payload[key] || '';
                }
            });
            return payload;
        }

        // Herkunft ergaenzen (NexusCore). Parameter in der URL dieser Seite
        // wurden gerade in die versteckten Felder gelesen und haben Vorrang. Ohne
        // Einwilligung kennt NexusCore nur diese Seite und ihre Vorseite; erst
        // mit Einwilligung liefert die Sitzung, womit der Besuch begonnen hat.
        function mergeSessionAttribution(payload) {
            var core = window.NexusCore;
            var attribution = core && typeof core.getLeadAttributionPayload === 'function' ? core.getLeadAttributionPayload() : {};
            var campaign = core && typeof core.getCampaignContext === 'function' ? core.getCampaignContext() : {};

            ['landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url'].forEach(function (key) {
                if (attribution[key]) {
                    payload[key] = attribution[key];
                }
            });

            if (campaign.entry_referrer_url) {
                payload.referrer_url = campaign.entry_referrer_url;
            }

            [['ads_source', attribution], ['ads_keyword', attribution], ['utm_medium', campaign], ['utm_campaign', campaign]].forEach(function (pair) {
                var key = pair[0];
                var source = pair[1] || {};

                if (!payload[key] && source[key]) {
                    payload[key] = source[key];
                }
            });

            // Nur den bekannten GBP-Einstieg übernehmen. Die Kontakt-URL bleibt
            // unmarkiert, damit der interne Klick keinen zweiten Besuch zählt.
            if (!payload.ads_source && !payload.utm_medium && !payload.utm_campaign && document.referrer) {
                var previousPage = new URL(document.referrer);
                if (previousPage.origin === window.location.origin &&
                    previousPage.pathname === '/wordpress-agentur-hannover/' &&
                    previousPage.searchParams.get('utm_source') === 'google' &&
                    previousPage.searchParams.get('utm_medium') === 'organic' &&
                    previousPage.searchParams.get('utm_campaign') === 'google_business_profile') {
                    payload.ads_source = 'google';
                    payload.utm_medium = 'organic';
                    payload.utm_campaign = 'google_business_profile';
                }
            }

            return payload;
        }

        function getSelectedType() {
            var selected = 'audit';

            Array.prototype.forEach.call(typeInputs, function (input) {
                if (input.checked) {
                    selected = input.value;
                }
            });

            return selected;
        }

        function toggleContextField(field, shouldShow) {
            if (!field) {
                return;
            }

            field.classList.toggle('is-hidden', !shouldShow);

            var control = field.querySelector('input, select, textarea');
            if (!control) {
                return;
            }

            if (!shouldShow) {
                control.value = '';
            }
        }

        function syncFocusOptions(requestType) {
            if (!focusSelect) {
                return;
            }

            Array.prototype.forEach.call(focusSelect.options, function (option) {
                if (!option.value) {
                    option.hidden = false;
                    option.disabled = false;
                    return;
                }

                var types = (option.getAttribute('data-types') || '').split(',');
                var isAllowed = types.indexOf(requestType) !== -1;

                option.hidden = !isAllowed;
                option.disabled = !isAllowed;
            });

            if (focusSelect.selectedOptions.length && focusSelect.selectedOptions[0].disabled) {
                focusSelect.value = '';

                // Der Themenschritt wird uebersprungen, wenn schon ein gueltiger Wert
                // aus der URL kam (/kontakt/?type=project&focus=implementation_scope).
                // Wechselt der Besucher danach den Anfragetyp, kann genau dieser Wert
                // hier ungueltig werden. Bliebe der Schritt dann uebersprungen, stuende
                // ein leeres Pflichtfeld unsichtbar im Formular und der Versand wuerde
                // stumm blockieren — derselbe stille Lead-Verlust, den die
                // invalid_focus_type-Pruefung serverseitig verhindert.
                var focusStep = form.querySelector('[data-contact-step="focus"]');
                if (focusStep && focusStep.getAttribute('data-contact-step-skip') === 'true') {
                    focusStep.setAttribute('data-contact-step-skip', 'false');
                    updateContactFlowUi();
                }
            }
        }

        function syncFormExperience() {
            var requestType = getSelectedType();
            syncFocusOptions(requestType);
            var content = typeContent[requestType] || typeContent.audit;
            if (requestType === 'project' && focusSelect && projectFocusCopy && Object.prototype.hasOwnProperty.call(projectFocusCopy, focusSelect.value)) {
                content = Object.assign({}, content, projectFocusCopy[focusSelect.value]);
            }

            toggleContextField(timelineField, content.showTimeline);
            toggleContextField(budgetField, content.showBudget);

            if (focusLabel) {
                focusLabel.textContent = content.focusLabel;
            }

            if (focusHelp) {
                focusHelp.textContent = content.focusHelp;
            }

            if (timelineLabel) {
                timelineLabel.textContent = content.timelineLabel + ' ';
                var span = document.createElement('span');
                span.textContent = 'optional';
                timelineLabel.appendChild(span);
            }

            if (messageLabel) {
                messageLabel.textContent = content.messageLabel;
            }

            if (messageHelp) {
                messageHelp.textContent = content.messageHelp;
            }

            if (messageField && !messageOptional) {
                messageField.placeholder = projectFocusCopy ? content.messagePlaceholder : (scopedMessagePlaceholder !== null ? scopedMessagePlaceholder : content.messagePlaceholder);
                messageField.minLength = content.messageMinlength;
            }

            syncBriefing(content);
            currentSubmitLabel = projectFocusCopy ? content.submitLabel : (scopedSubmitLabel || content.submitLabel);

            if (submitButton && !submitButton.disabled) {
                submitButton.textContent = currentSubmitLabel;
            }

            if (timelineSelect && !content.showTimeline) {
                timelineSelect.value = '';
            }

            // Update type status bar if present
            if (typeStatusBar) {
                var statusValue = typeStatusBar.querySelector('.contact-type-status__value');
                if (statusValue) {
                    var labels = {
                        audit: 'Marktcheck',
                        analysis: 'Website-Analyse',
                        project: 'Projektanfrage',
                        implementation: 'Umsetzung',
                        ongoing: 'Weiterentwicklung',
                        ersteinschaetzung: 'Ersteinschätzung'
                    };
                    statusValue.textContent = labels[requestType] || 'Marktcheck';
                }
            }
        }

        Array.prototype.forEach.call(typeInputs, function (input) {
            input.addEventListener('change', function () {
                syncFormExperience();
                updateContactFlowUi();
                scheduleContactAutoAdvance('type');
            });
        });

        if (focusSelect) {
            focusSelect.addEventListener('change', function () {
                syncFormExperience();
                clearFieldErrors();
                if (focusSelect.value) {
                    scheduleContactAutoAdvance('focus');
                }
            });
        }

        if (topics && focusSelect) {
            topics.querySelectorAll('[data-contact-topic]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (isSubmitting) return;
                    focusSelect.value = button.dataset.contactTopic;
                    syncFormExperience();
                    goToNextContactFlowStep();
                });
            });
            focusSelect.closest('[data-contact-field]').hidden = true;
            topics.hidden = false;
        }

        if (flowNextButton) {
            flowNextButton.addEventListener('click', function () {
                goToNextContactFlowStep();
            });
        }

        if (flowPrevButton) {
            flowPrevButton.addEventListener('click', function () {
                goToPrevContactFlowStep();
            });
        }

        syncFormExperience();
        updateContactFlowUi();

        // ── Submit handler ──
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (isSubmitting) return;
            clearFieldErrors();
            setFeedback('', '');

            var activeSteps = getActiveContactFlowSteps();
            if (currentFlowIndex < activeSteps.length - 1) {
                goToNextContactFlowStep();
                return;
            }

            if (!validateForm()) {
                return;
            }

            var payload = getPayload();
            isSubmitting = true;
            cancelContactAutoAdvance();
            var unlockForm = window.NexusCore.lockForm(form);
            setPending(true);

            window.NexusCore.submitJson(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            })
                .then(function (result) {
                    if (!result.ok || result.data.ok !== true) {
                        var errorMessage = result.data && result.data.error
                            ? result.data.error
                            : (window.NexusContactConfig && window.NexusContactConfig.errorMessage) || 'Die Anfrage konnte gerade nicht gesendet werden.';

                        // Try to map server-side field errors
                        if (result.data && result.data.error_code) {
                            var codeFieldMap = {
                                'missing_name': 'name',
                                'invalid_email': 'email',
                                'missing_request_type': 'request_type',
                                'missing_focus': 'focus',
                                'invalid_focus_type': 'focus',
                                'missing_timeline': 'timeline',
                                'invalid_timeline': 'timeline',
                                'invalid_budget': 'budget',
                                'invalid_ad_budget': 'ad_budget',
                                'invalid_website': 'website_url',
                                'invalid_linkedin': 'linkedin_url',
                                'message_too_short': 'message',
                                'missing_website': 'website_url',
                                'missing_consent': 'consent'
                            };
                            var fieldName = codeFieldMap[result.data.error_code];
                            if (fieldName) {
                                var invalidField = setFieldError(fieldName, errorMessage);
                                if (invalidField) showContactFlowStepOf(invalidField);
                            }
                        }

                        throw new Error(errorMessage);
                    }

                    // Vor den Aufraeumarbeiten melden: eine angenommene Anfrage darf
                    // nicht als Fehler zaehlen, falls danach etwas wirft.
                    emitContactFlow('form_submitted');
                    form.reset();
                    renderedFocus = null;
                    syncFormExperience();
                    setContactFlowStep(0);

                    var successMessage = result.data.message
                        || (window.NexusContactConfig && window.NexusContactConfig.successMessage)
                        || 'Danke. Ihre Anfrage ist eingegangen.';

                    setFeedback(successMessage, 'success');
                })
                .catch(function (error) {
                    emitContactFlow('form_submit_error');
                    setFeedback(error && error.message ? error.message : 'Die Anfrage konnte gerade nicht gesendet werden.', 'error');
                })
                .finally(function () {
                    unlockForm();
                    isSubmitting = false;
                    setPending(false);
                    syncFormExperience();
                    var invalidField = form.querySelector('[aria-invalid="true"]');
                    if (invalidField) invalidField.focus();
                });
        });

        // Clear field errors on input
        form.addEventListener('input', function (e) {
            var fieldWrap = e.target.closest('[data-contact-field]');
            if (!fieldWrap) return;
            var errorEl = fieldWrap.querySelector('.contact-field__error');
            if (errorEl) {
                errorEl.textContent = '';
                errorEl.classList.add('is-hidden');
            }
            e.target.removeAttribute('aria-invalid');
        });

        form.addEventListener('change', function (e) {
            if (e.target.name === 'consent') {
                var errorEl = document.getElementById('contact-consent-error');
                if (errorEl) {
                    errorEl.textContent = '';
                    errorEl.classList.add('is-hidden');
                }
                e.target.removeAttribute('aria-invalid');
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initContactForm);
    } else {
        initContactForm();
    }
})();
