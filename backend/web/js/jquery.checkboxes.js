/*
 * Special version for range checkbox selected in any table columns
 * checkboxes.js 1.2.0
 * (c) 2013 - 2016 Rubens Mariuzzo
 * http://github.com/rmariuzzo/checkboxes.js/LICENSE
 * 
 * https://plnkr.co/edit/lsJvQMGJ1tfLtMnDwkkn?p=preview
 */
'use strict';

var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

(function ($) {
    var Checkboxes = function () {
        function Checkboxes(context) {
            _classCallCheck(this, Checkboxes);

            this.$context = context;
        }

        _createClass(Checkboxes, [{
            key: 'check',
            value: function check() {
                this.$context.find(':checkbox').filter(':not(:disabled)').filter(':visible').prop('checked', true).trigger('change');
            }
        }, {
            key: 'uncheck',
            value: function uncheck() {
                this.$context.find(':checkbox:visible').filter(':not(:disabled)').prop('checked', false).trigger('change');
            }
        }, {
            key: 'toggle',
            value: function toggle() {
                this.$context.find(':checkbox:visible').filter(':not(:disabled)').each(function (i, element) {
                    var $checkbox = $(element);
                    $checkbox.prop('checked', !$checkbox.is(':checked'));
                }).trigger('change');
            }
        }, {
            key: 'max',
            value: function max(_max) {
                var _this = this;

                if (_max > 0) {
                    (function () {
                        var instance = _this;
                        _this.$context.on('click.checkboxes.max', ':checkbox', function () {
                            if (instance.$context.find(':checked').length === _max) {
                                instance.$context.find(':checkbox:not(:checked)').prop('disabled', true);
                            } else {
                                instance.$context.find(':checkbox:not(:checked)').prop('disabled', false);
                            }
                        });
                    })();
                } else {
                    this.$context.off('click.checkboxes.max');
                }
            }
        }, {
            key: 'range',
            value: function range(enable, selector) {
                var _this2 = this;

                if (enable) {
                    (function () {
                        var instance = _this2;
                        
                        if (!selector) selector = ':checkbox'

                        _this2.$context.on('click.checkboxes.range', selector, function (event) {
                            var $checkbox = $(event.target);

                            if (event.shiftKey && instance.$last) {
                                var $checkboxes = instance.$context.find(selector + ':visible');
                                var from = $checkboxes.index(instance.$last);
                                var to = $checkboxes.index($checkbox);
                                var start = Math.min(from, to);
                                var end = Math.max(from, to) + 1;

                                $checkboxes.slice(start, end).filter(':not(:disabled)').prop('checked', $checkbox.prop('checked')).trigger('change');
                            }
                            instance.$last = $checkbox;
                        });
                    })();
                } else {
                    this.$context.off('click.checkboxes.range');
                }
            }
        }]);

        return Checkboxes;
    }();

    var old = $.fn.checkboxes;

    $.fn.checkboxes = function (method) {
        var args = Array.prototype.slice.call(arguments, 1);

        return this.each(function (i, element) {
            var $this = $(element);

            var instance = $this.data('checkboxes');
            if (!instance) {
                $this.data('checkboxes', instance = new Checkboxes($this));
            }

            if (typeof method === 'string' && instance[method]) {
                instance[method].apply(instance, args);
            }
        });
    };

    $.fn.checkboxes.Constructor = Checkboxes;

    $.fn.checkboxes.noConflict = function () {
        $.fn.checkboxes = old;
        return this;
    };

    var dataApiClickHandler = function dataApiClickHandler(event) {
        var el = $(event.target);
        var href = el.attr('href');
        var $context = $(el.data('context') || href && href.replace(/.*(?=#[^\s]+$)/, ''));
        var action = el.data('action');

        if ($context && action) {
            if (!el.is(':checkbox')) {
                event.preventDefault();
            }
            $context.checkboxes(action);
        }
    };

    var dataApiDomReadyHandler = function dataApiDomReadyHandler() {
        $('[data-toggle^=checkboxes]').each(function () {
            var el = $(this);
            var actions = el.data();
            delete actions.toggle;
            for (var action in actions) {
                el.checkboxes(action, actions[action]);
            }
        });
    };

    $(document).on('click.checkboxes.data-api', '[data-toggle^=checkboxes]', dataApiClickHandler);
    $(document).on('ready.checkboxes.data-api', dataApiDomReadyHandler);
})(window.jQuery);
