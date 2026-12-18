export default function Pemberitahuan({ jenis = 'info', children }) {
    return <div className={`pemberitahuan ${jenis}`}>{children}</div>;
}