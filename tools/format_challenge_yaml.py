#!/usr/bin/env python3
"""Format challenge.yaml files."""

import argparse
import re
import sys
from pathlib import Path

import yaml


REWRITE_USERS = ('gizmore', 'space', 'livinskull', 'tehron', 'noother', 'kalle', 'nurfed', 'Mawekl', 'quangntenemy', 'sabretooth', 'kwisatz', 'jjk', 'dianshi', 'dloser', 'phiber', 'Z', 'Mart', 'monnino', 'XcrackX')
REWRITE_USERS = ()


class ChallengeDumper(yaml.SafeDumper):
    pass


class TitleString(str):  # noqa: FURB189
    __slots__ = ()


class CommentBlock(str):
    __slots__ = ()


def represent_title_string(dumper, value):
    return dumper.represent_scalar("tag:yaml.org,2002:str", str(value))


def represent_comment_block(dumper, value):
    return dumper.represent_scalar("tag:yaml.org,2002:str", str(value), style="|")


ChallengeDumper.add_representer(TitleString, represent_title_string)
ChallengeDumper.add_representer(CommentBlock, represent_comment_block)


def preserve_title_values(value):
    if isinstance(value, dict):
        result = {}
        for key, item in value.items():
            if key == '_comment' and isinstance(item, str):
                result[key] = CommentBlock(item)
            elif key in ('title', 'title_html') and isinstance(item, str):
                result[key] = TitleString(item)
            else:
                result[key] = preserve_title_values(item)
        return result
    if isinstance(value, list):
        return [preserve_title_values(item) for item in value]
    return value


def represent_compact_list(dumper, value):
    node = yaml.SafeDumper.represent_list(dumper, value)
    if all(isinstance(item, (str, int, float, bool)) or item is None for item in value):
        node.flow_style = True
    return node


ChallengeDumper.add_representer(list, represent_compact_list)


def split_semantic_line(value):
    pattern = (
        r'.*?(?:'
        r'[.!]+[ \t]*(?=\r?\n|$)'
        r'|[.!]+[ \t]+(?=[A-ZÄÖÜ])'
        r'|(?:<br\s*/?>[ \t]*)+'
        r'|$)'
    )

    lines = [
        line.strip()
        for line in re.findall(pattern, value, re.DOTALL)
        if line.strip()
    ]

    result = []
    for line in lines:
        if len(line) > 120:
            result.extend(
                part.strip()
                for part in re.split(r'(?<=[a-zA-Z],)[ \t]+', line)
                if part.strip()
            )
        else:
            result.append(line)

    return '\n'.join(result)


def represent_multiline_string(dumper, value):
    value = value.lstrip("\n")
    style = "|" if "\n" in value or value.count('<br/>') > 1 else None
    if value.strip():
        value = split_semantic_line(value)
    style = "|" if "\n" in value else style
    if style == '|':
        for user in REWRITE_USERS:
            if user in value:
                value = re.sub(r'\b%s\b(?!\})' % user, '{user:%s}' % user, value)
    return dumper.represent_scalar("tag:yaml.org,2002:str", value, style=style)


ChallengeDumper.add_representer(str, represent_multiline_string)


def validate_references(data):
    """Check cross-field references that JSON Schema cannot express."""
    errors = []
    if not isinstance(data, dict):
        return errors
    source_code = data.get('source_code', {})
    if not isinstance(source_code, dict):
        source_code = {}
    if 'source_default' in data:
        name = data['source_default']
        if isinstance(name, str) and name not in source_code:
            errors.append('source_default must name an entry in source_code')
        elif isinstance(name, str):
            entry = source_code[name]
            if isinstance(entry, dict) and entry.get('highlight') is False:
                errors.append('source_default must name a highlight-enabled source')
    boxes = data.get('boxes', {})
    if not isinstance(boxes, dict):
        boxes = {}
    layout = data.get('layout', [])
    if isinstance(layout, list):
        builtins = {'info', 'source', 'credits', 'disclaimer'}
        for name in layout:
            if isinstance(name, str) and name not in builtins and name not in boxes:
                errors.append(f'layout references unknown box: {name}')
    return errors


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("root", nargs="?", default="www/challenge")
    parser.add_argument("--apply", action="store_true")
    parser.add_argument("--check", action="store_true", help="fail when files are not canonically formatted")
    parser.add_argument("--file", action="append", dest="files", help="check or format only this file")
    args = parser.parse_args()

    code = 0
    files = [Path(file) for file in args.files] if args.files else sorted(Path(args.root).rglob("challenge.yaml"))
    for path in files:
        try:
            original = path.read_text(encoding="utf-8")
            data = preserve_title_values(yaml.safe_load(original))
        except yaml.YAMLError as exc:
            print('ERROR', path, exc)
            code = 1
            continue

        validation_errors = validate_references(data)
        if validation_errors:
            for error in validation_errors:
                print('ERROR', path, error)
            code = 1
            continue

        formatted = yaml.dump(
            data,
            Dumper=ChallengeDumper,
            allow_unicode=True,
            default_flow_style=False,
            sort_keys=False,
            width=120,
        )
        if args.check and formatted != original:
            print('NOT FORMATTED', path)
            code = 1
        if args.apply:
            path.write_text(formatted, encoding="utf-8")
        else:
            if not args.check:
                print(path)
    if not args.apply and not args.check:
        print(f"Dry run: {len(files)} file(s). Re-run with --apply to format them.")
    return code


if __name__ == "__main__":
    sys.exit(main())
