import React from 'react';
import { Badge } from '@/components/ui/badge';
import { Switch } from '@/components/ui/switch';
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';

type RowData = Record<string, any>;
type UrlGetter = string | ((row: RowData) => string);

export const columnRenderers = {
    status: (colorMap: Record<string, string> = {}, defaultColor = 'bg-gray-100 text-gray-800') => {
        return (value: unknown) => {
            if (value === null || value === undefined) return <span>-</span>;

            if (typeof value === 'boolean') {
                return (
                    <Badge
                        className={cn(
                            'capitalize',
                            value ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                        )}
                    >
                        {value ? 'Active' : 'Inactive'}
                    </Badge>
                );
            }

            const key = String(value);
            const color = colorMap[key] || defaultColor;
            return <Badge className={cn('capitalize', color)}>{key}</Badge>;
        };
    },

    image: (
        className = 'h-16 w-20 rounded-md object-cover shadow-sm',
        fallbackSrc = 'https://placehold.co/200x150?text=Image+Not+Found',
    ) => {
        return (value: unknown) => {
            if (!value) return <div className="text-center text-gray-400">No image</div>;

            const valueStr = String(value);
            const imageSrc = valueStr.startsWith('http') ? valueStr : `/storage/${valueStr}`;

            return (
                <div className="flex justify-center">
                    <img
                        src={imageSrc}
                        alt="Image"
                        className={className}
                        onError={(e) => {
                            e.currentTarget.src = fallbackSrc;
                        }}
                    />
                </div>
            );
        };
    },

    price: (currency = 'USD', locale = 'en-US') => {
        return (value: unknown) => {
            if (value === null || value === undefined) return <span>-</span>;

            const numValue = typeof value === 'string' ? parseFloat(value) : Number(value);

            return (
                <span className="text-sm font-medium">
                    {numValue.toLocaleString(locale, { style: 'currency', currency })}
                </span>
            );
        };
    },

    date: (includeTime = false) => {
        return (value: unknown) => {
            if (!value) return <span>-</span>;

            try {
                if (typeof window !== 'undefined' && (window as any).appSettings?.formatDateTime) {
                    const formatted = (window as any).appSettings.formatDateTime(value, false);
                    return <span className="text-sm">{formatted}</span>;
                }

                const date = new Date(String(value));
                const options: Intl.DateTimeFormatOptions = includeTime
                    ? { dateStyle: 'medium', timeStyle: 'short' }
                    : { dateStyle: 'medium' };
                return <span className="text-sm">{date.toLocaleDateString('en-US', options)}</span>;
            } catch {
                return <span className="text-sm">{String(value)}</span>;
            }
        };
    },

    boolean: () => {
        return (value: unknown) => <span>{value ? 'Yes' : 'No'}</span>;
    },

    relation: (field: string) => {
        return (_value: unknown, row?: RowData) => {
            if (!row) return <span>-</span>;
            return row[field] ? <span>{row[field]}</span> : <span>-</span>;
        };
    },

    link: (getUrl: UrlGetter, className = 'text-blue-600 hover:underline', newTab = false) => {
        return (value: unknown, row: RowData) => {
            if (!value) return <span>-</span>;

            const url = typeof getUrl === 'function' ? getUrl(row) : getUrl.replace(':id', String(row.id));

            return (
                <Link href={url} className={className} target={newTab ? '_blank' : undefined}>
                    {String(value)}
                </Link>
            );
        };
    },

    button: (
        label: string,
        getUrl: UrlGetter,
        className = 'px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600',
        newTab = false,
    ) => {
        return (_value: unknown, row: RowData) => {
            const url = typeof getUrl === 'function' ? getUrl(row) : getUrl.replace(':id', String(row.id));

            return (
                <Link href={url} className={className} target={newTab ? '_blank' : undefined}>
                    {label}
                </Link>
            );
        };
    },

    switch: (onToggle?: (id: unknown, checked: boolean) => void, disabled = false) => {
        return (value: unknown, row: RowData) => {
            const handleToggle = () => {
                if (!disabled && onToggle) {
                    onToggle(row.id, !value);
                }
            };

            return React.createElement('div', { className: 'flex items-center justify-center' }, [
                React.createElement(Switch, {
                    key: 'switch',
                    checked: Boolean(value),
                    onCheckedChange: handleToggle,
                    disabled,
                }),
            ]);
        };
    },
};
