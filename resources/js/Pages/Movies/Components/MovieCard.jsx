import { Link, useForm } from '@inertiajs/react';

export default function MovieCard({ movie }) {
    const { post, processing } = useForm({});

    const toggleFavorite = () => {
        post(route('movies.favorite', movie.id));
    };

    return (
        <div className="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <img src={movie.poster} alt={movie.title} className="w-full h-64 object-cover" />
            <div className="p-4">
                <h3 className="font-bold text-lg mb-1">{movie.title}</h3>
                <div className="flex justify-between text-sm text-gray-600 mb-2">
                    <span>{movie.year}</span>
                    <span>⭐ {movie.rating}</span>
                </div>
                <p className="text-gray-700 text-sm mb-4 line-clamp-3">
                    {movie.description}
                </p>
                <div className="flex justify-between items-center">
                    <Link
                        href={route('movies.show', movie.id)}
                        className="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
                    >
                        Details →
                    </Link>
                    <button
                        onClick={toggleFavorite}
                        disabled={processing}
                        className={`px-3 py-1 rounded-full text-sm font-semibold transition ${
                            movie.is_favorite
                                ? 'bg-red-100 text-red-600 hover:bg-red-200'
                                : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
                        }`}
                    >
                        {movie.is_favorite ? '♥ Favourite' : '♡ Add to favourites'}
                    </button>
                </div>
            </div>
        </div>
    );
}