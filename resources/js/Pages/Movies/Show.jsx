import { Head, Link } from '@inertiajs/react';

export default function Show({ movie }) {
    return (
        <>
            <Head title={movie.title} />
            <div className="min-h-screen bg-gray-100 py-8">
                <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <Link href={route('movies.index')} className="text-indigo-600 hover:text-indigo-900 mb-6 inline-block">
                        ← Back to movies
                    </Link>
                    <div className="bg-white rounded-lg shadow-md overflow-hidden">
                        <div className="md:flex">
                            <img src={movie.poster} alt={movie.title} className="w-full md:w-1/3 h-96 object-cover" />
                            <div className="p-6 md:w-2/3">
                                <h1 className="text-3xl font-bold mb-2">{movie.title}</h1>
                                <div className="flex gap-4 text-gray-600 mb-4">
                                    <span>{movie.year}</span>
                                    <span>⭐ {movie.rating}</span>
                                </div>
                                <p className="text-gray-700 leading-relaxed">{movie.description}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}